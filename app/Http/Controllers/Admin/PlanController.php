<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\PlanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\DataTables;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $pages = Plan::latest();

            return DataTables::of($pages)
                ->addIndexColumn()
                ->filter(function ($query) {
                    if (request()->has('search') && $search = request('search')['value']) {
                        $query->where(function ($q) use ($search) {
                            $q->Where('name', 'like', "%{$search}%")
                            ->orWhere('priority', 'like', "%{$search}%")
                            ->orWhere('status', 'like', "%{$search}%")
                            ->orWhere('created_at', 'like', "%{$search}%");
                        });
                    }
                })
                ->editColumn('status', function ($row) {
                    return $row->status
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('Y-m-d H:i:s');
                })
                ->editColumn('message', function ($row) {
                    $original = $row->message ?? '';
                    $limit = 30;
                    $short = \Illuminate\Support\Str::limit($original, $limit);
                    if (strlen($original) <= $limit) {
                        return '<span>'.e($original).'</span>';
                    }
                    return '
                        <span>'.e($short).'</span>
                        <a href="javascript:void(0)"
                        class="text-primary viewMessage ms-1"
                        data-message="'.e($original).'">
                            <i class="fa fa-eye"></i>
                        </a>';
                })
                ->addColumn('action', function ($row) {
                    return '
                        <div class="d-flex gap-1">
                            <a href="javascript:void(0);" data-title="Edit Plan" data-size="modal-lg"
                            data-route="'. route('plan.edit',$row->id) .'" class="btn btn-sm btn-primary common_model" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            <button data-id="'.$row->id.'"
                                data-table-id="plan"
                                data-route="'.route('plan.destory', $row->id).'" 
                                class="btn btn-sm btn-danger delete" title="Delete">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    ';
                })
                ->rawColumns(['status','action','created_at','message'])
                ->make(true);
        }
        return view('admin.plans.index');
    }

    public function create()
    {
        $html = view('admin.plans.create')->render();

        return response()->json([
            'html' => $html
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                 => 'required|string|max:255',
            'priority'             => 'required|integer|min:1',
            'status'               => 'required|boolean',
            'details'              => 'required|array|min:1',
            'details.*.point'      => 'required|string|max:255',
            'details.*.show'       => 'required|boolean',
        ]);

        DB::beginTransaction();

        try {
            // ================= Create Plan =================
            $plan = Plan::create([
                'name'     => $validated['name'],
                'priority' => $validated['priority'],
                'status'   => $validated['status'],
            ]);

            // ================= Create Plan Details =================
            foreach ($validated['details'] as $detail) {
                PlanDetail::create([
                    'plan_id' => $plan->id,
                    'point'   => $detail['point'],
                    'show'    => $detail['show'],
                ]);
            }

            DB::commit();

            storeNotification(
                'New Plan Added',
                'Plan "' . $plan->name . '" New Plan Added',
                'plan',
                1
            );

            return redirect()
                ->route('plan.index')
                ->with('success', 'Plan created successfully!');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function edit($id)
    {
        $plan = Plan::with('details')->find($id);

        if (!$plan) {
            return response()->json([
                'success' => false,
                'error'   => 'Plan not found'
            ]);
        }

        $html = view('admin.plans.edit', compact('plan'))->render();

        return response()->json([
            'success' => true,
            'html'    => $html
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'                 => 'required|string|max:255',
            'priority'             => 'required|integer|min:1',
            'status'               => 'required|boolean',
            'details'              => 'required|array|min:1',
            'details.*.point'      => 'required|string|max:255',
            'details.*.show'       => 'required|boolean',
            'details.*.id'         => 'nullable|integer|exists:plan_details,id',
        ]);

        DB::beginTransaction();

        try {
            $plan = Plan::findOrFail($id);

            // ================= Update Plan =================
            $plan->update([
                'name'     => $validated['name'],
                'priority' => $validated['priority'],
                'status'   => $validated['status'],
            ]);

            $existingDetailIds = $plan->details()->pluck('id')->toArray();
            $submittedIds = [];

            // ================= Update / Create Details =================
            foreach ($validated['details'] as $detail) {

                if (!empty($detail['id'])) {
                    // Update existing
                    PlanDetail::where('id', $detail['id'])->update([
                        'point' => $detail['point'],
                        'show'  => $detail['show'],
                    ]);

                    $submittedIds[] = $detail['id'];
                } else {
                    // Create new
                    $new = PlanDetail::create([
                        'plan_id' => $plan->id,
                        'point'   => $detail['point'],
                        'show'    => $detail['show'],
                    ]);

                    $submittedIds[] = $new->id;
                }
            }

            // ================= Delete Removed Details =================
            $toDelete = array_diff($existingDetailIds, $submittedIds);

            if (!empty($toDelete)) {
                PlanDetail::whereIn('id', $toDelete)->delete();
            }

            DB::commit();
            storeNotification(
                'Plan Edited',
                'Plan "' . $plan->name . '" Plan Edited',
                'plan',
                1
            );
            return redirect()
                ->route('plan.index')
                ->with('success', 'Plan updated successfully!');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Something went wrong!');
        }
    }

    public function destroy($id)
    {
        $plan = Plan::with('details')->findOrFail($id);

        DB::beginTransaction();

        try {
            $plan->details()->delete();

            $plan->delete();

            DB::commit();

            storeNotification(
                'Plan Deleted',
                'Plan "' . $plan->name . '" deleted successfully',
                'plan',
                1
            );

            return response()->json([
                'status'  => true,
                'message' => 'Plan deleted successfully'
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => 'Delete failed'
            ]);
        }
    }


    public function deleteDetail($id)
    {
        $detail = PlanDetail::find($id);

        if (!$detail) {
            return response()->json([
                'status'  => false,
                'message' => 'Detail not found'
            ]);
        }

        $detail->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Plan detail deleted successfully'
        ]);
    }
}
