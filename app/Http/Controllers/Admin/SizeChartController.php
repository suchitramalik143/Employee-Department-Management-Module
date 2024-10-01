<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SizeChart;
use App\Models\SizeChartDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\View;

class SizeChartController extends Controller
{
    public function index()
    {
        $data['lists'] = SizeChart::with('details')->withCount('details')->paginate(20);
        return view('admin.pages.sizeList', $data);
    }
    public function store(Request $request)
    {
        $chart = $request->validate([
            'name' => 'required|max:100',
            'size' => 'required|array',
            'size.*.internal_dia' => 'nullable|numeric',
            'size.*.circumference' => 'nullable|numeric',
        ]);

        try {
            $slug = Str::slug($chart['name']);
            $isExists = SizeChart::where('slug', $slug)->first();

            if ($isExists) {
                return redirect()->back()->with('error', "Size Chart with the same name/slug already exists.")->withInput();
            }

            $chart['slug'] = $slug;
            $sizeChart = SizeChart::create($chart);

            foreach ($chart['size'] as $size) {
                SizeChartDetail::create([
                    'size_chart_id' => $sizeChart->id,
                    'internal_dia' => $size['internal_dia'] ?: 0,
                    'circumference' => $size['circumference'] ?: 0,
                ]);
            }

            return redirect()->back()->with('success', "Size Chart added successfully.");
        } catch (\Exception $e) {
            return back()->with('error', handleExceptionMessage($e))->withInput();
        }
    }
    public function edit($id)
    {
        try {
            $data['lists'] = SizeChart::where('id', $id)->with('details')->firstOrFail();
            return view('admin.pages.editSizeChart', $data);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', config('errors.unexpected') . $e->getMessage());
        }
    }
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'size' => 'required|array',
            'size.*.internal_dia' => 'nullable|numeric',
            'size.*.circumference' => 'nullable|numeric',
            'size.*.id' => 'nullable|integer',
            'remove_ids' => 'nullable|string',
        ]);

        try {
            $chart = SizeChart::findOrFail($id);

            $slug = Str::slug($data['name']);
            if ($slug !== $chart->slug) {
                $isExists = SizeChart::where('slug', $slug)->where('id', '!=', $id)->exists();
                if ($isExists) {
                    return redirect()->back()->with('error', "Size chart with the same name/slug already exists.")->withInput();
                }
                $data['slug'] = $slug;
            }

            $chart->update([
                'name' => $data['name'],
                'slug' => $slug,
            ]);

            foreach ($data['size'] as $size) {
                if (!empty($size['id'])) {
                    $detail = SizeChartDetail::findOrFail($size['id']);
                    $detail->update([
                        'internal_dia' => $size['internal_dia'] ?? $detail->internal_dia,
                        'circumference' => $size['circumference'] ?? $detail->circumference,
                    ]);
                } else {
                    $chart->details()->create([
                        'internal_dia' => $size['internal_dia'] ?? 0,
                        'circumference' => $size['circumference'] ?? 0,
                    ]);
                }
            }

            if (!empty($data['remove_ids'])) {
                $removeIds = explode(',', $data['remove_ids']);
                SizeChartDetail::whereIn('id', $removeIds)->delete();
            }

            return redirect()->route('size.chart')->with('success', 'Size chart updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }


    public function delete(Request $request, $id)
    {
        // printData($id);
        // die();
        try {
            SizeChartDetail::where('size_chart_id', $id)->delete();
            SizeChart::where([
                ['id', $id],
            ])->delete();
            return redirect()->back()->with('success', "SizeChart deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', handleExceptionMessage($e, true));
        }
    }
}
