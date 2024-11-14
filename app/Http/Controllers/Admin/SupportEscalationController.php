<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CcAddressModal;
use App\Models\SupportEscalation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class SupportEscalationController extends Controller
{
    public function index()
    {
        $data['lists'] = SupportEscalation::with('values')->withCount('values')->orderBy('created_at','desc')->paginate(20);
        return view('admin.pages.supportEscalation.list', $data);
    }
    public function store(Request $request)
    {
        // printData($request->toArray());
        // die();
        $data = $request->validate([
            'to_address' => 'required|max:250',
            'unit' => 'required',
            'value' => 'min:1|max:3',
        ]);
        $request->validate([
            'cc_address' => 'nullable|max:250',
        ]);
        try {
            $detail=SupportEscalation::create($data);
           $values = explode(',', $request->get('cc_address'));

           foreach ($values as $value) {
               $value = trim($value);
                CcAddressModal::create([
                   'support_escalation_role_id' => $detail->id,
                   'cc_address' => $value,
                ]);
           }
            return redirect()->back()->with('success', "Support Escalation added successfully.");

        } catch (\Exception $e) {
            return back()->with('error',  $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        try {
            $data['detail'] = SupportEscalation::with('values')->where('id', $id)->firstOrFail();
            return view('admin.pages.supportEscalation.edit', $data);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', config('errors.unexpected') . $e->getMessage());
        }
    }
    // public function update(Request $request, $id)
    // {
    //     $data = $request->validate([
    //         'to_address' => 'required|max:250',
    //         'cc_address' => 'nullable|max:250',
    //         'unit' => 'required',
    //         'value' => 'min:1|max:100',
    //     ]);
    //     try {
    //         $detail = SupportEscalation::findOrFail($id);
    //         $detail->update($data);
    //         return redirect()->back()->with('success', "Support Escalation updated successfully.");
    //     } catch (\Exception $e) {
    //         return back()->with('error', $e->getMessage())->withInput();
    //     }
    // }
    public function update(Request $request, $id)
    {
        // printData($request->toArray());
        // die();
        $data = $request->validate([
            'to_address' => 'required|max:250',
            'unit' => 'required',
            'value' => 'required|numeric|min:1|max:999',
        ]);

        $request->validate([
            'cc_address' => 'nullable|string|max:250',
        ]);

        try {
            $detail = SupportEscalation::findOrFail($id);
            $data['status'] = $request->has('status');
            $detail->update($data);

            $values = explode(',', $request->get('cc_address'));

            try {
                CcAddressModal::where('support_escalation_role_id', $detail->id)
                    ->whereNotIn('cc_address', $values)
                    ->delete();
            } catch (\Exception $e) {
                // Handle deletion errors if needed
            }

            foreach ($values as $value) {
                $isExists = CcAddressModal::where([
                    ['support_escalation_role_id', $detail->id],
                    ['cc_address', $value]
                ])->first();

                if (!$isExists) {
                    CcAddressModal::create([
                        'support_escalation_role_id' => $detail->id,
                        'cc_address' => $value
                    ]);
                }
            }

            return redirect()->back()->with('success', "Support Escalation updated successfully.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }


    public function destroy(Request $request, $id)
    {
        try {
            SupportEscalation::where([
                ['id', $id],
            ])->delete();
            return redirect()->back()->with('success', "Support Escalation deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', handleExceptionMessage($e, true));
        }
    }
}
