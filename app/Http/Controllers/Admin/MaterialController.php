<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\MaterialAttribute;
use App\Models\MaterialPriceLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Export\ExportFromArrayExcel;
use App\Imports\ImportExcelFile;

class MaterialController extends Controller
{
    public function index()
    {
        $data['lists'] = Material::with('attributes')->withCount('attributes')->orderBy('created_at','desc')->paginate(20);
        return view('admin.pages.material.list', $data);
    }
    public function store(Request $request)
    {
        // printData($request->toArray());
        // die();
        $data = $request->validate([
            'title' => 'required|max:100',
            'unit' => 'required',
            'type' => 'required',
            'code' => 'min:1|max:10|unique:materials,code',
            'image' => 'sometimes|mimes:jpg,jpeg,png|max:5120',

        ], [
            'image.mimes' => 'Invalid file type. Only JPG, JPEG, and PNG files are allowed.',
            'image.max' => 'Maximum 5MB file size exceeded.',
        ]);
        $attr= $request->validate([
            'attributes' => 'required|array',
            'attributes.*.title' => 'required|max:100',
            'attributes.*.source' => 'sometimes',
            'attributes.*.price' => 'required|numeric',
        ]);

        try {
            $slug = Str::slug($data['title']);
            $isExists = Material::where('slug', $slug)->first();
            if ($isExists) {
                return redirect()->back()->with('error', "Material with the same name/slug already exists.")->withInput();
            }
            $data['slug'] = $slug;
            $data['status'] = $request->has('status');

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filePath = handleFileUpload($file, 'upload/material');
                $data['image'] = $filePath;
            }

            $material = Material::create($data);

            foreach ($attr['attributes'] as $attributeData) {
                $attribute = MaterialAttribute::create([
                    'material_id' => $material->id,
                    'title' => $attributeData['title'],
                    'price' => $attributeData['price'],
                    'source' => 'manual',
                ]);

                $this->logPrice($material->id, $attribute->id, $attributeData['price'],'manual');
            }
            return redirect()->back()->with('success', "Material added successfully.");

        } catch (\Exception $e) {
            return back()->with('error',  $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        try {
            $data['detail'] = Material::with('attributes')->where('id', $id)->firstOrFail();
            return view('admin.pages.material.edit', $data);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', config('errors.unexpected') . $e->getMessage());
        }
    }
    public function update(Request $request, $id)
    {

        $data = $request->validate([
            'title' => 'required|max:100',
            'unit' => 'required',
            'type' => 'required',
            'code' => 'min:1|max:10' ,
            'image' => 'sometimes|mimes:jpg,jpeg,png|max:5120',

        ], [
            'image.mimes' => 'Invalid file type. Only JPG, JPEG, and PNG files are allowed.',
            'image.max' => 'Maximum 5MB file size exceeded.',
        ]);
        $attr= $request->validate([
            'attributes' => 'required|array',
            'attributes.*.id' => 'sometimes|exists:material_attributes,id',
            'attributes.*.source' => 'sometimes',
            'attributes.*.title' => 'required|max:100',
            'attributes.*.price' => 'required|numeric',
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

            $sizeIds = collect($attr['attributes'])->filter(fn($size) => isset($size['id']))->pluck('id')->toArray();

            MaterialAttribute::where('material_id', $id)->whereNotIn('id', $sizeIds)->delete();
            foreach ($attr['attributes'] as $attributeData) {
                if (isset($attributeData['id'])) {
                    $attributeDetail = MaterialAttribute::find($attributeData['id']);
                    if ($attributeDetail) {
                        $attributeDetail->update([
                            'title' => $attributeData['title'],
                            'price' => $attributeData['price'],
                        ]);
                        $this->logPrice($material->id, $attributeData['id'], $attributeData['price'],'manual');
                    }
                } else {
                    $attribute= MaterialAttribute::create([
                        'material_id' => $material->id,
                        'title' => $attributeData['title'],
                         'price' => $attributeData['price'],
                         'source' => 'manual'
                    ]);
                    $this->logPrice($material->id, $attribute->id, $attributeData['price'] ,'manual');
                }
            }

            return redirect()->route('material.index')->with('success', "Material updated successfully.");
        } catch (\Exception $e) {
            return back()->with('error',  $e->getMessage())->withInput();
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
    public function download(Request $request)
    {
        $attr = MaterialAttribute::with('material')->get();
        $data[] = [
            'id',
            'metal ',
            'purity',
            'price_per_unit',
        ];
        foreach ($attr as $row) {
            $data[] = [
                $row->material_id,
                $row->material->title,
                $row->title,
                $row->price

            ];
        }
        return Excel::download(new ExportFromArrayExcel($data, "bulk_material_list", "B2"), 'bulk_material_list.xlsx');
    }
    public function updateBulkData(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xls,xlsx|max:5120',
        ]);

        try {
            $file = $request->file('excel_file')->store('uploads');
            $fileData = Excel::toArray(new ImportExcelFile(), $file)[0];
            // printData($fileData);
            // die();

            foreach ($fileData as $data) {
                $materialId = $data['id'];
                $price = $data['price_per_unit'];

                $materialAttr = MaterialAttribute::where('material_id', $materialId)->first();

                if ($materialAttr) {
                    $materialAttr->update(['price' => $price]);
                    $this->logPrice($materialAttr->material_id, $materialAttr->id, $price, 'bulk_upload');
                }
            }

            return redirect()->back()->with('success', "Materials updated successfully.");
        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred: ' . $e->getMessage())->withInput();
        }
    }


    private function logPrice($materialId, $attributeId, $price, $source)
    {
        MaterialPriceLog::create([
            'material_id' => $materialId,
            'attribute_id' => $attributeId,
            'price' => $price,
            'source' => $source,
        ]);
    }

}
