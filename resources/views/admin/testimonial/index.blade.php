@extends('admin.layouts.app')

@section('title', 'Testimonials List')

@section('content')

    <style>
        .video-wrapper {
            width: 300px;
            height: 120px;
            margin: auto;
            overflow: hidden;
            border-radius: 6px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .video-wrapper iframe {
            width: 100% !important;
            height: 100% !important;
            border: none;
        }

        #testimonial-table td,
        #testimonial-table th {
            text-align: center;
            vertical-align: middle;
        }
    </style>
    <div class="main">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.index') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Testimonials</li>
            </ol>
        </nav>

        <!-- Card -->
        <div class="card-custom">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>Testimonials List</h4>

                <a href="{{ route('testimonial.create') }}" class="btn btn-success">
                    Add Testimonial
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center" id="testimonial-table">
                    <thead>
                        <tr class="text-center">
                            <th width="10">S.No</th>
                            <th>Video</th>
                            <th width="80">Status</th>
                            <th width="100">Action</th>
                        </tr>
                    </thead>
                </table>
            </div>

        </div>

    </div>

@endsection


@section('scripts')

    <script>
        $(document).ready(function() {

            let table = $('#testimonial-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('testimonial.index') }}",

                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },

                    {
                        data: 'video',
                        name: 'video',
                        orderable: false,
                        searchable: false
                    },

                    {
                        data: 'status',
                        name: 'status'
                    },

                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });


        });
    </script>

@endsection
