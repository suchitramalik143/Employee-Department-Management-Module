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
        $data['lists'] = SizeChart::with('details')->paginate(20);
        return view('admin.pages.sizeList', $data);
    }
    public function store(Request $request)
    {
        $chart = $request->validate([
            'name' => 'required|max:100',
            'size' => 'required|array',
            'size.*.internal_dia' => 'required|numeric',
            'size.*.circumference' => 'required|numeric',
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
                    'internal_dia' => $size['internal_dia'] ,
                    'circumference' => $size['circumference'] ,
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
            'size.*.internal_dia' => 'required|numeric',
            'size.*.circumference' => 'required|numeric',
            'size.*.id' => 'nullable|numeric',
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

            $sizeIds = collect($data['size'])->filter(fn($size) => isset($size['id']))->pluck('id')->toArray();

            SizeChartDetail::where('size_chart_id', $id)->whereNotIn('id', $sizeIds)->delete();

            foreach ($data['size'] as $sizeData) {
                if (isset($sizeData['id'])) {
                    $sizeDetail = SizeChartDetail::find($sizeData['id']);
                    if ($sizeDetail) {
                        $sizeDetail->update([
                            'internal_dia' => $sizeData['internal_dia'],
                            'circumference' => $sizeData['circumference']
                        ]);
                    }
                } else {
                    SizeChartDetail::create([
                        'size_chart_id' => $chart->id,
                        'internal_dia' => $sizeData['internal_dia'],
                        'circumference' => $sizeData['circumference']
                    ]);
                }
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
