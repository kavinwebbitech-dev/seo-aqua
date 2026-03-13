@extends('admin.layouts.app')

@section('content')
    <style>
        .banner-editor .ck-editor__editable {
            min-height: 400px;
        }

        .page-editor .ck-editor__editable {
            min-height: 400px;
        }
    </style>

    <div class="main">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('blog.index') }}">Blogs</a></li>
                <li class="breadcrumb-item active" aria-current="page">Create Blog</li>
            </ol>
        </nav>

        <div class="card-custom">
            <h4 class="mb-4">Create New Blog</h4>

            <form method="POST" id="blogForm" action="{{ route('blog.store') }}" enctype="multipart/form-data">
                @csrf


                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Blog Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title') }}">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Blog Image <span class="text-danger">*</span></label>
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>


                <div class="row mb-3">
                    <div class="col-md-6 banner-editor">
                        <label class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror"
                            rows="3">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</di /v>
                            @enderror
                        </div>
                        <div class="col-md-6 banner-editor">
                            <label class="form-label">Extra Content</label>
                            <textarea id="extra_content" name="extra_content" class="form-control @error('extra_content') is-invalid @enderror"
                                rows="3">{{ old('extra_content') }}</textarea>
                            @error('extra_content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Extra Content 2</label>
                            <textarea id="extra_content_2" name="extra_content_2" class="form-control"
                                @error('extra_content_2') is-invalid @enderror>
                            {{ old('extra_content_2') }}
                        </textarea>
                            @error('extra_content_2')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Extra Content 3</label>
                            <textarea id="extra_content_3" name="extra_content_3"
                                class="form-control @error('extra_content_3') is-invalid @enderror">
                {{ old('extra_content_3') }}
                    </textarea>
                            @error('extra_content_3')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <label class="form-label mt-3">List Items</label>
                            <button type="button" class="btn btn-primary mt-2 d-flexflex-end" id="addItem">+</button>
                        </div><br>
                        <div id="listWrapper">

                            @php
                                $listItems = old('extra_list', json_decode($blog->extra_list ?? '[]'));
                            @endphp

                            @if (!empty($listItems))
                                @foreach ($listItems as $key => $item)
                                    <div class="input-group mt-2 list-item">
                                        <input type="text" name="extra_content_list[]" class="form-control"
                                            value="{{ $item }}" placeholder="Enter list item">

                                        <button type="button" class="btn btn-danger removeItem">-</button>
                                    </div>
                                    @error('extra_content_list')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endforeach
                            @endif

                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label">Tags</label>
                            <textarea name="tags" class="form-control" rows="2" placeholder="UV, STP, Wastewater">{{ old('tags', $blog->tags ?? '') }}</textarea>
                            @error('tags')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Meta Title <span class="text-danger">*</span></label>
                            <input type="text" name="meta_title"
                                class="form-control @error('meta_title') is-invalid @enderror"
                                value="{{ old('meta_title') }}">
                            @error('meta_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Meta Description <span class="text-danger">*</span></label>
                            <input type="text" name="meta_description"
                                class="form-control @error('meta_description') is-invalid @enderror"
                                value="{{ old('meta_description') }}">
                            @error('meta_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Meta Keywords</label>
                            <input type="text" name="meta_keywords"
                                class="form-control @error('meta_keywords') is-invalid @enderror"
                                value="{{ old('meta_keywords') }}">
                            @error('meta_keywords')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>




                    <div class="mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">Create Blog</button>

            </form>
        </div>

    </div>
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {

            // ADD ITEM
            $('#addItem').click(function() {

                $('#listWrapper').append(`
            <div class="input-group mb-2 list-item">
                <input type="text" name="extra_content_list[]" 
                       class="form-control" 
                       placeholder="Enter list item">

                <button type="button" 
                        class="btn btn-danger removeItem">
                    -
                </button>
            </div>
        `);

            });

            // REMOVE ITEM
            $(document).on('click', '.removeItem', function() {
                $(this).closest('.list-item').remove();
            });

        });
    </script>
    <script>
        let bannerEditor, pageEditor, extraEditor, extraEditor2, extraEditor3;;

        ClassicEditor.create(document.querySelector('#description'), {
                toolbar: [
                    'title', '|',
                    'bold', 'italic', 'underline', 'strikethrough',
                    'link',
                    'bulletedList', 'numberedList',
                    'blockQuote',
                    'undo', 'redo'
                ]
            })
            .then(editor => {
                bannerEditor = editor;
                editor.ui.view.editable.element.style.height = '150px';
                editor.ui.view.editable.element.style.overflowY = 'auto';
            });

        ClassicEditor.create(document.querySelector('#page_content'), {
                toolbar: [
                    'title', '|',
                    'bold', 'italic', 'underline', 'strikethrough',
                    'link',
                    'bulletedList', 'numberedList',
                    'blockQuote',
                    'undo', 'redo'
                ]
            })
            .then(editor => {
                pageEditor = editor;
                editor.ui.view.editable.element.style.height = '400px';
                editor.ui.view.editable.element.style.overflowY = 'auto';
            });
        ClassicEditor.create(document.querySelector('#extra_content'), {
                toolbar: [
                    'heading', '|',
                    'bold', 'italic', 'underline', 'strikethrough',
                    'link',
                    'bulletedList', 'numberedList',
                    'blockQuote',
                    'undo', 'redo'
                ]
            })
            .then(editor => {
                extraEditor = editor;
                editor.ui.view.editable.element.style.height = '400px';
                editor.ui.view.editable.element.style.overflowY = 'auto';
            })
        ClassicEditor.create(document.querySelector('#extra_content_2'), {
                toolbar: [
                    'heading', '|',
                    'bold', 'italic', 'underline', 'strikethrough',
                    'link',
                    'bulletedList', 'numberedList',
                    'blockQuote',
                    'undo', 'redo'
                ]
            })
            .then(editor => {
                extraEditor2 = editor;
                editor.ui.view.editable.element.style.height = '400px';
                editor.ui.view.editable.element.style.overflowY = 'auto';
            })
        ClassicEditor.create(document.querySelector('#extra_content_3'), {
                toolbar: [
                    'heading', '|',
                    'bold', 'italic', 'underline', 'strikethrough',
                    'link',
                    'bulletedList', 'numberedList',
                    'blockQuote',
                    'undo', 'redo'
                ]
            })
            .then(editor => {
                extraEditor3 = editor;
                editor.ui.view.editable.element.style.height = '400px';
                editor.ui.view.editable.element.style.overflowY = 'auto';
            })
    </script>

    {{-- <script>
        $(document).ready(function() {
            $.validator.addMethod('filesize', function(value, element, param) {
                if (element.files.length === 0) {
                    return true;
                }
                return element.files[0].size <= param;
            }, 'File size must be less than 1 MB');

            $('#blogForm').validate({
                ignore: [],

                rules: {
                    title: {
                        required: true,
                        maxlength: 255
                    },

                    image: {
                        required: true,
                        filesize: 1048576
                    },

                    meta_title: {
                        required: true,
                        maxlength: 255
                    },
                    meta_description: {
                        required: true,
                        maxlength: 255
                    },
                    extra_content: {
                        required: true
                    },
                    extra_content_2: {
                        required: true
                    },
                    extra_content_3: {
                        required: true
                    },
                    "extra_content_list[]": {
                        required: true
                    },
                    tags: {
                        maxlength: 500
                    },
                    // meta_keywords: {
                    //     required: true,
                    //     maxlength: 255
                    // },
                    description: {
                        required: true
                    },
                    status: {
                        required: true
                    }
                },

                messages: {
                    image: {
                        required: "Please upload an image",
                        extension: "Only jpg, jpeg, png, webp allowed",
                        filesize: "Image must be less than 1 MB"
                    },
                    description: {
                        required: "Please enter paragraph content"
                    },
                    // extra_content: {
                    //     required: "Please enter paragraph content"
                    // },
                    extra_content_2: {
                        required: "Please enter paragraph content"
                    },
                    extra_content_3: {
                        required: "Please enter paragraph content"
                    }
                },

                errorClass: 'text-danger',
                errorElement: 'div',

                errorPlacement: function(error, element) {
                    if (element.attr("id") === "description") {
                        error.insertAfter($('.banner-editor .ck-editor'));
                    } else {
                        error.insertAfter(element);
                    }
                },

                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },

                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },

                submitHandler: function(form) {

                    // Sync ALL CKEditors
                    $('#description').val(bannerEditor.getData());
                    $('#extra_content').val(extraEditor.getData());
                    $('#extra_content_2').val(extraEditor2.getData());
                    $('#extra_content_3').val(extraEditor3.getData());



                    let hasListValue = false;
                    $('input[name="extra_content_list[]"]').each(function() {
                        if ($(this).val().trim() !== '') {
                            hasListValue = true;
                        }
                    });

                    if (!hasListValue) {
                        alert('Please add at least one list item');
                        return false;
                    }

                    form.submit();
                }
            });
        });
    </script> --}}

    <script>
        $(document).ready(function() {

            // Custom file size validation
            $.validator.addMethod('filesize', function(value, element, param) {
                if (element.files.length === 0) {
                    return true;
                }
                return element.files[0].size <= param;
            }, 'File size must be less than 1 MB');


            // Custom CKEditor required validation
            $.validator.addMethod("ckrequired", function(value, element) {

                let editorData = '';

                if (element.id === "description") {
                    editorData = bannerEditor.getData();
                }
                if (element.id === "extra_content") {
                    editorData = extraEditor.getData();
                }
                if (element.id === "extra_content_2") {
                    editorData = extraEditor2.getData();
                }
                if (element.id === "extra_content_3") {
                    editorData = extraEditor3.getData();
                }

                // Remove HTML tags & check real content
                editorData = editorData.replace(/<[^>]*>/gi, '').trim();

                return editorData.length > 0;

            }, "Please enter paragraph content");


            $('#blogForm').validate({

                ignore: [],

                rules: {
                    title: {
                        required: true,
                        maxlength: 255
                    },

                    image: {
                        required: true,
                        extension: "jpg|jpeg|png|webp",
                        filesize: 1048576
                    },

                    meta_title: {
                        required: true,
                        maxlength: 255
                    },

                    meta_description: {
                        required: true,
                        maxlength: 255
                    },

                    description: {
                        ckrequired: true
                    },
                    extra_content_2: {
                        ckrequired: true
                    },

                    // extra_content_3: {
                    //     ckrequired: true
                    // },

                    "extra_content_list[]": {
                        required: true
                    },

                    tags: {
                        required: true,
                        maxlength: 500
                    },

                    status: {
                        required: true
                    }
                },

                messages: {
                    image: {
                        required: "Please upload an image",
                        extension: "Only jpg, jpeg, png, webp allowed",
                        filesize: "Image must be less than 1 MB"
                    },

                    description: {
                        ckrequired: "Please enter paragraph content"
                    },

                    extra_content: {
                        ckrequired: "Please enter paragraph content"
                    },

                    extra_content_2: {
                        ckrequired: "Please enter paragraph content"
                    },

                    // extra_content_3: {
                    //     ckrequired: "Please enter paragraph content"
                    // }
                },

                errorClass: 'text-danger',
                errorElement: 'div',

                errorPlacement: function(error, element) {

                    if (element.attr("id") === "description") {
                        error.insertAfter($('.banner-editor .ck-editor'));
                    } else if (
                        element.attr("id") === "extra_content" ||
                        element.attr("id") === "extra_content_2" ||
                        element.attr("id") === "extra_content_3"
                    ) {
                        error.insertAfter($(element).next('.ck-editor'));
                    } else {
                        error.insertAfter(element);
                    }
                },

                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },

                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },

                submitHandler: function(form) {

                    // Sync CKEditor data before submit
                    $('#description').val(bannerEditor.getData());
                    $('#extra_content').val(extraEditor.getData());
                    $('#extra_content_2').val(extraEditor2.getData());
                    $('#extra_content_3').val(extraEditor3.getData());

                    form.submit();
                }

            });

        });
    </script>
@endsection
