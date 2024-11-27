<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\View;

class CurrencyController extends Controller
{
    public function index()
    {
        $data['lists'] = Currency::paginate(20);
        return view('admin.pages.currency.list', $data);
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'code' => 'required|min:1|max:3|unique:currency,code',
            'symbol' => 'required|max:10',
            'conversion_rate' => 'required|numeric',
        ]);

        try {
            $slug = Str::slug($data['name']);
            $isExists = Currency::where('slug', $slug)->first();

            if ($isExists) {
                return redirect()->back()->with('error', "Currency with the same name/slug already exists.")->withInput();
            }
            $data['slug'] = $slug;
            $data['status'] = $request->has('status');

            Currency::create($data);
            return redirect()->back()->with('success', "Currency added successfully.");
        } catch (\Exception $e) {
            return back()->with('error', handleExceptionMessage($e))->withInput();
        }
    }
    public function edit($id)
    {
        try {
            $data['detail'] = Currency::where('id', $id)->firstOrFail();
            $response['value'] = (string)View::make('admin.pages.currency.edit', $data);
            $response['code'] = 200;
            $response['success'] = true;
            $response['msg'] = 'Currency detail received';
        } catch (\Exception $e) {
            $response['code'] = 400;
            $response['success'] = false;
            $response['msg'] = handleExceptionMessage($e);
        }
        return response()->json($response);
    }


    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'code' => 'required|min:1|max:3|unique:currency,code,' . $id,
            'symbol' => 'required|max:10',
            'conversion_rate' => 'required|numeric',

        ]);
        try {
            $detail = Currency::findOrFail($id);
            $slug = Str::slug($data['name']);
            if ($slug !== $detail->slug) {
                $isExists = Currency::where('slug', $slug)->where('id', '!=', $id)->exists();
                if ($isExists) {
                    return redirect()->back()->with('error', "Currency with the same name/slug already exists.")->withInput();
                }
                $data['slug'] = $slug;
            }
            $data['status'] = $request->has('status') ;
            $detail->update($data);
            return redirect()->back()->with('success', "Currency updated successfully.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
    public function destroy(Request $request, $id)
    {

        try {
            Currency::where([
                ['id', $id],
            ])->delete();
            return redirect()->back()->with('success', "Currency deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', handleExceptionMessage($e, true));
        }
    }
}
