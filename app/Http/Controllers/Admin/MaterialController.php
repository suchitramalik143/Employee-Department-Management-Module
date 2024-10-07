<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    public function index()
    {
        $data['lists'] = Material::orderBy('created_at','desc')->paginate(20);
        return view('admin.pages.material.list', $data);
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'unit' => 'required',
            'unit_price' => 'required|numeric',
            'image' => 'sometimes|mimes:jpg,jpeg,png|max:5120',
        ], [
            'image.mimes' => 'Invalid file type. Only JPG, JPEG, and PNG files are allowed.',
            'image.max' => 'Maximum 5MB file size exceeded.',
        ]);

        try {
            $slug = Str::slug($data['name']);
            $isExists = Material::where('slug', $slug)->first();
            if ($isExists) {
                return redirect()->back()->with('error', "Material with the same name/slug already exists.")->withInput();
            }
            $data['slug'] = $slug;
            $data['status'] = $request->has('status') ;

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filePath = handleFileUpload($file, 'upload/material');
                $data['image'] = $filePath;
            }

            Material::create($data);
            return redirect()->back()->with('success', "Material added successfully.");

        } catch (\Exception $e) {
            return back()->with('error', handleExceptionMessage($e))->withInput();
        }
    }
    public function edit($id)
    {
        try {
            $data['detail'] = Material::where('id', $id)->firstOrFail();
            return view('admin.pages.material.edit', $data);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', config('errors.unexpected') . $e->getMessage());
        }
    }
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'unit' => 'required',
            'unit_price' => 'required|numeric',
            'image' => 'sometimes|mimes:jpg,jpeg,png|max:5120',
        ], [
            'image.mimes' => 'Invalid file type. Only JPG, JPEG, and PNG files are allowed.',
            'image.max' => 'Maximum 5MB file size exceeded.',
        ]);

        try {
            $detail = Material::findOrFail($id);

            $slug = Str::slug($data['name']);

            if ($slug !== $detail->slug) {
                $isExists = Material::where('slug', $slug)->where('id', '!=', $id)->exists();
                if ($isExists) {
                    return redirect()->back()->with('error', "Material with the same name/slug already exists.")->withInput();
                }
                $data['slug'] = $slug;
            }

            $data['status'] = $request->has('status');

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filePath = handleFileUpload($file, 'upload/material', $detail->image);
                $data['image'] = $filePath;
            }
            $detail->update($data);
            return redirect()->route('material.index')->with('success', "Material updated successfully.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function destroy(Request $request, $id)
    {

        try {
            Material::where([
                ['id', $id],
            ])->delete();
            return redirect()->back()->with('success', "Material deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', handleExceptionMessage($e, true));
        }
    }

}
