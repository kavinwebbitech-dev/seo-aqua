<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Career;
use Yajra\DataTables\Facades\DataTables;

class CareerController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $data = \App\Models\Career::latest()->get();

            return datatables()->of($data)
                ->addIndexColumn()
                ->editColumn('status', function ($row) {
                    return $row->status
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function ($row) {
                    return '
                    <a href="' . route('careers.edit', $row->id) . '" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></a>
                                
                     <button data-id="' . $row->id . '"
                                data-table-id="career-table"
                                data-route="' . route('careers.destroy', $row->id) . '" 
                                class="btn btn-sm btn-danger delete" title="Delete">
                                <i class="fa fa-trash"></i>
                            </button>
                ';
                })

                ->rawColumns(['action', 'status'])
                ->make(true);
        }

        return view('admin.careers.index');
    }

    public function create()
    {
        return view('admin.careers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'position' => 'required'
        ]);

        Career::create($request->all());

        return redirect()->route('careers.index')->with('success', 'Created Successfully');
    }

    public function edit($id)
    {
        $career = Career::findOrFail($id);
        return view('admin.careers.edit', compact('career'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'position' => 'required'
        ]);

        $career = Career::findOrFail($id);
        $career->update($request->all());

        return redirect()->route('careers.index')->with('success', 'Updated Successfully');
    }

    public function destroy($id)
    {
        Career::findOrFail($id)->delete();

        return response()->json(['success' => true]);
    }
}
