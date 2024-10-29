<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Export\ExportFromArrayExcel;
use App\Models\Product;
use App\Imports\ImportExcelFile;

class BulkActionController extends Controller
{
    public function bulkAction(){
        $data['lists'] = Product::orderBy('created_at','desc')->paginate(20);

        return view('admin.pages.bulkAction.list',$data);
    }
    public function download(Request $request)
    {
        $attr = Product::get();
        $data[] = [
            'id',
            'meta_title ',
            'meta_description',
            'description',
        ];
        foreach ($attr as $row) {
            $data[] = [
                $row->id,
                $row->meta_title,
                $row->meta_description,
                $row->description
            ];
        }
        return Excel::download(new ExportFromArrayExcel($data, "bulk_product_list", "B2"), 'bulk_product_list.xlsx');
    }
    public function updateBulkProductData(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xls,xlsx|max:5120',
        ]);

        try {
            $file = $request->file('excel_file')->store('uploads');
            $fileData = Excel::toArray(new ImportExcelFile(), $file)[0];
            
            foreach ($fileData as $data) {
                $id=$data['id'];
                $metaTitle = $data['meta_title'];
                $metaDesc = $data['meta_description'];
                $description = $data['description'];

                $product = Product::where('id', $id)->first();

                if ($product) {
                    $product->update([
                        'meta_title' => $metaTitle ,
                        'meta_description' => $metaDesc,
                        'description' => $description,
                ]);
                }
            }

            return redirect()->back()->with('success', "Products updated successfully.");
        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred: ' . $e->getMessage())->withInput();
        }
    }


}
