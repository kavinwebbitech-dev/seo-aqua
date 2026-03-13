<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Job;
use Yajra\DataTables\Facades\DataTables;

class JobController extends Controller
{

    public function index(Request $request)
    {

        if ($request->ajax()) {

            $data = Job::latest()->get();

            return DataTables::of($data)

                ->addIndexColumn()

                ->addColumn('resume', function ($row) {

                    if ($row->resume) {

                        return '<a href="' . url('public/resume/' . $row->resume) . '" target="_blank" class="btn btn-sm " style="background-color:#17a2b8;color:#fff;">
                                Download
                                </a>';
                    }

                    return '-';
                })

                ->editColumn('created_at', function ($row) {

                    return $row->created_at->format('d-m-Y');
                })

                ->rawColumns(['resume'])

                ->make(true);
        }

        return view('admin.jobs.index');
    }
}
