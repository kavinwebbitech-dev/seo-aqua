@extends('admin.layouts.app')
@section('title', 'Edit Testimonial')

@section('content')

<div class="main">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.index') }}">Dashboard</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('testimonial.index') }}">Testimonials</a>
            </li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>

    <div class="card-custom p-4">

        <h4 class="mb-3">Edit Testimonial</h4>

        <form action="{{ route('testimonial.update', $data->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label>Name *</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name', $data->name) }}" required>
            </div>

            <!-- Designation -->
            <div class="mb-3">
                <label>Designation</label>
                <input type="text" name="designation" class="form-control"
                       value="{{ old('designation', $data->designation) }}">
            </div>

            <!-- Message -->
            <div class="mb-3">
                <label>Message *</label>
                <textarea name="message" rows="4" class="form-control" required>{{ old('message', $data->message) }}</textarea>
            </div>

            <!-- Image -->
            {{-- <div class="mb-3">
                <label>Image</label>
                <input type="file" name="image" class="form-control" id="imageInput">

                @if($data->image)
                    <div class="mt-2">
                        <img src="{{ asset($data->image) }}"
                             width="70" height="70"
                             style="border-radius:50%;">
                    </div>
                @endif

                <img id="preview" style="margin-top:10px;display:none;width:70px;height:70px;border-radius:50%;">
            </div> --}}

            <!-- Status -->
            <div class="mb-3">
                <label>Status *</label>
                <select name="status" class="form-control">
                    <option value="1" {{ $data->status == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ $data->status == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <!-- Submit -->
            <button class="btn btn-success">Update</button>
            <a href="{{ route('testimonial.index') }}" class="btn btn-secondary">Back</a>

        </form>

    </div>

</div>

@endsection


@section('scripts')
<script>
document.getElementById('imageInput').onchange = function (evt) {
    let [file] = this.files;
    if (file) {
        let preview = document.getElementById('preview');
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    }
};
</script>
@endsection