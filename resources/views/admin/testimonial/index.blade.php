@extends('admin.layouts.app')
@section('title', 'Testimonial Page | ' . config('app.name'))

@section('content')

<style>
    #testimonial-table {
        font-size: 13.5px;
    }

    #testimonial-table th {
        padding: 10px 12px;
    }

    #testimonial-table td {
        padding: 8px 12px;
    }
</style>

<div class="main">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.index') }}">Dashboard</a>
            </li>
            <li class="breadcrumb-item active">Testimonials List</li>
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
            <table class="table table-bordered table-striped no-wrap"
                   id="testimonial-table"
                   style="min-width: 900px;">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Name</th>
                        <th>Message</th>
                        {{-- <th>Image</th> --}}
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

    </div>

</div>

@endsection

@section('scripts')

<script>
$(function () {

    $('#testimonial-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('testimonial.index') }}",

        columns: [
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false,
                className: 'text-center'
            },
            { data: 'name', name: 'name' },

            {
                data: 'message',
                name: 'message',
                render: function(data) {
                    return data.length > 50
                        ? data.substr(0, 50) + '...'
                        : data;
                }
            },

            // {
            //     data: 'image',
            //     name: 'image',
            //     orderable: false,
            //     searchable: false
            // },

            {
                data: 'status',
                name: 'status',
                orderable: false,
                searchable: false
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