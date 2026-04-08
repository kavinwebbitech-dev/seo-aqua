<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\File;
use Illuminate\Support\Str;

// class TestimonialController extends Controller
// {
//     public function index(Request $request)
//     {
//         if ($request->ajax()) {

//             $data = Testimonial::latest()->get();

//             return DataTables::of($data)
//                 ->addIndexColumn()

//                 ->editColumn('message', function ($row) {
//                     return Str::limit($row->message, 50);
//                 })

//                 ->editColumn('status', function ($row) {
//                     return $row->status
//                         ? '<span class="badge bg-success">Active</span>'
//                         : '<span class="badge bg-danger">Inactive</span>';
//                 })
//                 ->addColumn('action', function ($row) {
//                     return '
//                     <a href="' . route('testimonial.edit', $row->id) . '"
//                         class="btn btn-sm btn-primary">
//                         <i class="fa fa-edit"></i>
//                     </a>
//                      <button
//                                 class="btn btn-sm btn-danger delete"
//                                 data-id="' . $row->id . '"
//                                 data-table-id="testimonial-table"
//                                 data-route="' . route('testimonial.delete', $row->id) . '"
//                                 title="Delete">
//                                 <i class="fa fa-trash"></i>
//                             </button>
//                 ';
//                 })

//                 ->rawColumns(['status', 'action'])
//                 ->make(true);
//         }

//         return view('admin.testimonial.index');
//     }

//     public function create()
//     {
//         return view('admin.testimonial.create');
//     }

//     public function store(Request $request)
//     {
//         $request->validate([
//             'name' => 'required',
//             'message' => 'required',
//         ]);

//         $imagePath = null;

//         // if ($request->hasFile('image')) {

//         //     $file = $request->file('image');
//         //     $name = time() . '_' . $file->getClientOriginalName();

//         //     $path = public_path('uploads/testimonial');

//         //     if (!File::exists($path)) {
//         //         File::makeDirectory($path, 0755, true);
//         //     }

//         //     $file->move($path, $name);
//         //     $imagePath = 'uploads/testimonial/' . $name;
//         // }

//         Testimonial::create([
//             'name' => $request->name,
//             'designation' => $request->designation,
//             'message' => $request->message,
//             // 'image' => $imagePath,
//             'status' => $request->status
//         ]);

//         return redirect()->route('testimonial.index')
//             ->with('success', 'Created Successfully');
//     }

//     public function edit($id)
//     {
//         $data = Testimonial::findOrFail($id);
//         return view('admin.testimonial.edit', compact('data'));
//     }

//     public function update(Request $request, $id)
//     {
//         $data = Testimonial::findOrFail($id);

//         $imagePath = $data->image;

//         // if ($request->hasFile('image')) {

//         //     if ($data->image && File::exists(public_path($data->image))) {
//         //         unlink(public_path($data->image));
//         //     }

//         //     $file = $request->file('image');
//         //     $name = time() . '_' . $file->getClientOriginalName();

//         //     $path = public_path('uploads/testimonial');

//         //     if (!File::exists($path)) {
//         //         File::makeDirectory($path, 0755, true);
//         //     }

//         //     $file->move($path, $name);
//         //     $imagePath = 'uploads/testimonial/' . $name;
//         // }

//         $data->update([
//             'name' => $request->name,
//             'designation' => $request->designation,
//             'message' => $request->message,
//             // 'image' => $imagePath,
//             'status' => $request->status
//         ]);

//         return redirect()->route('testimonial.index')
//             ->with('success', 'Updated Successfully');
//     }

//     // public function delete($id)
//     // {
//     //     $data = Testimonial::findOrFail($id);

//     //     if ($data->image && File::exists(public_path($data->image))) {
//     //         unlink(public_path($data->image));
//     //     }

//     //     $data->delete();

//     //     return response()->json([
//     //         'status'=>true,
//     //         'message'=>'Deleted Successfully'
//     //     ]);
//     // }
//     public function delete($id)
//     {
//         Testimonial::findOrFail($id)->delete();
//         return response()->json(['success' => true]);
//     }
// }


class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $data = Testimonial::latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('video', function ($row) {
                    return '
                        <div class="video-wrapper">
                            ' . $row->video_iframe . '
                        </div>
                    ';
                })

                ->editColumn('status', function ($row) {
                    return $row->status
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })

                ->addColumn('action', function ($row) {
                    return '
                        <a href="' . route('testimonial.edit', $row->id) . '" class="btn btn-sm btn-primary">
                            <i class="fa fa-edit"></i>
                        </a>

                        <button class="btn btn-sm btn-danger delete"
                            data-id="' . $row->id . '"
                            data-table-id="testimonial-table"
                            data-route="' . route('testimonial.delete', $row->id) . '">
                            <i class="fa fa-trash"></i>
                        </button>
                    ';
                })

                ->rawColumns(['video', 'status', 'action'])
                ->make(true);
        }

        return view('admin.testimonial.index');
    }

    // CREATE
    public function create()
    {
        return view('admin.testimonial.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'video_iframe' => 'required',
            'status' => 'required'
        ]);

        Testimonial::create($request->all());

        return redirect()->route('testimonial.index')
            ->with('success', 'Testimonial added successfully');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'video_iframe' => 'required',
            'status' => 'required'
        ]);

        $testimonial = Testimonial::findOrFail($id);
        $testimonial->update($request->all());

        return redirect()->route('testimonial.index')
            ->with('success', 'Updated successfully');
    }

    // EDIT
    public function edit($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        return view('admin.testimonial.edit', compact('testimonial'));
    }


    // DELETE
    public function delete($id)
    {
        Testimonial::findOrFail($id)->delete();

        return response()->json(['success' => true]);
    }
}
