<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\MaterialAttribute;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class MaterialController extends Controller
{
    public function index()
    {
        $data['lists'] = Material::with('attribute')->orderBy('created_at','desc')->paginate(20);
        return view('admin.pages.material.list', $data);
    }
    public function store(Request $request)
    {
        // printData($request->toArray());
        // die();
        $data = $request->validate([
            'title' => 'required|max:100',
            'type' => 'required',
            'image' => 'sometimes|mimes:jpg,jpeg,png|max:5120',
            'attributes' => 'required|array',
            'attributes.*.name' => 'required|max:100',
            'attributes.*.price' => 'required|numeric',
        ], [
            'image.mimes' => 'Invalid file type. Only JPG, JPEG, and PNG files are allowed.',
            'image.max' => 'Maximum 5MB file size exceeded.',
        ]);


        try {
            $slug = Str::slug($data['title']);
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

            $material= Material::create($data);

            foreach ($data['attributes'] as $attributeData) {
               $attribute = MaterialAttribute::create([
                    'material_id' => $material->id,
                    'name' => $attributeData['name'],
                    'price' => $attributeData['price'],
                ]);
                Log::info('Attribute Price:', [
                    'material_id' => $material->id,
                    'id' =>   $attribute->id,
                    'price' => $attributeData['price'],
                ]);
            }
            return redirect()->back()->with('success', "Material added successfully.");

        } catch (\Exception $e) {
            return back()->with('error', handleExceptionMessage($e))->withInput();
        }
    }
    public function edit($id)
    {
        try {
            $data['detail'] = Material::with('attribute')->where('id', $id)->firstOrFail();
            return view('admin.pages.material.edit', $data);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', config('errors.unexpected') . $e->getMessage());
        }
    }
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'title' => 'required|max:100',
            'type' => 'required',
            'image' => 'sometimes|mimes:jpg,jpeg,png|max:5120',
            'attributes' => 'required|array',
            'attributes.*.id' => 'sometimes|exists:material_attributes,id',
            'attributes.*.name' => 'required|max:100',
            'attributes.*.price' => 'required|numeric',
        ], [
            'image.mimes' => 'Invalid file type. Only JPG, JPEG, and PNG files are allowed.',
            'image.max' => 'Maximum 5MB file size exceeded.',
        ]);

        try {

            $material = Material::findOrFail($id);
            $slug = Str::slug($data['title']);


            if ($slug !== $material->slug) {
                $isExists = Material::where('slug', $slug)->where('id', '!=', $id)->exists();
                if ($isExists) {
                    return redirect()->back()->with('error', "Material with the same name/slug already exists.")->withInput();
                }
                $data['slug'] = $slug;
            }
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filePath = handleFileUpload($file, 'upload/material', $material->image);
                $data['image'] = $filePath;
            }

            $material->update($data);

            $sizeIds = collect($data['attributes'])->filter(fn($size) => isset($size['id']))->pluck('id')->toArray();

            MaterialAttribute::where('material_id', $id)->whereNotIn('id', $sizeIds)->delete();
            foreach ($data['attributes'] as $attributeData) {
                if (isset($attributeData['id'])) {
                    $attributeDetail = MaterialAttribute::find($attributeData['id']);
                    if ($attributeDetail) {
                        $attributeDetail->update([
                            'name' => $attributeData['name'],
                            'price' => $attributeData['price'],
                        ]);
                        Log::info('Attribute Price:', [
                            'material_id' => $material->id,
                            'id' =>    $attributeData['id'],
                            'price' => $attributeData['price'],
                        ]);
                    }
                } else {
                    $attribute= MaterialAttribute::create([
                        'material_id' => $material->id,
                        'name' => $attributeData['name'],
                         'price' => $attributeData['price'],
                    ]);
                    Log::info('Attribute Price:', [
                        'material_id' => $material->id,
                        'id' =>   $attribute->id,
                        'price' => $attributeData['price'],
                    ]);
                }
            }

            return redirect()->route('material.index')->with('success', "Material updated successfully.");
        } catch (\Exception $e) {
            return back()->with('error', handleExceptionMessage($e))->withInput();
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
