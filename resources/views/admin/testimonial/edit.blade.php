@extends('admin.layouts.app')

@section('content')

<div class="main">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('testimonial.index') }}">Testimonials</a></li>
            <li class="breadcrumb-item active">Edit Testimonial</li>
        </ol>
    </nav>

    <div class="card-custom">
        <h4 class="mb-4">Edit Testimonial</h4>

        <form method="POST" id="testimonialForm"
              action="{{ route('testimonial.update', $testimonial->id) }}">
            @csrf
            @method('POST') {{-- since your route uses POST --}}

            <div class="mb-3">
                <label class="form-label">Video Iframe <span class="text-danger">*</span></label>
                <textarea name="video_iframe"
                    class="form-control @error('video_iframe') is-invalid @enderror"
                    rows="4">{{ old('video_iframe', $testimonial->video_iframe) }}</textarea>

                @error('video_iframe')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="1" {{ $testimonial->status == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ $testimonial->status == 0 ? 'selected' : '' }}>Inactive</option>
                </select>

                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update Testimonial</button>

        </form>
    </div>

</div>

@endsection


@section('scripts')
<script>
$(document).ready(function() {

    $('#testimonialForm').validate({
        rules: {
            video_iframe: {
                required: true
            },
            status: {
                required: true
            }
        },

        messages: {
            video_iframe: {
                required: "Please enter iframe code"
            }
        },

        errorClass: 'text-danger',
        errorElement: 'div',

        highlight: function(element) {
            $(element).addClass('is-invalid');
        },

        unhighlight: function(element) {
            $(element).removeClass('is-invalid');
        }
    });

});
</script>
@endsection