@extends('admin.admin_master')

@section('title', 'Edit Blog')

@push('styles')
    <!-- Quill css -->
    <link href="{{ asset('backend/assets/libs/quill/quill.core.js') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/libs/quill/quill.snow.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/libs/quill/quill.bubble.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('content')
    @vite(['resources/js/app.js'])
    <div class="content-page">
        <div class="content">
            <!-- Start Content-->
            <div class="container-xxl">
                <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                    <div class="flex-grow-1">
                        <h4 class="fs-18 fw-semibold m-0">Blog</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="tab-pane pt-4" id="profile_setting" role="tabpanel">
                                    <div class="row">
                                        <div class="row">
                                            <div class="col-lg-12 col-xl-12">
                                                <div class="card border mb-0">
                                                    <div class="card-header">
                                                        <div class="row align-items-center">
                                                            <div class="col">
                                                                <h4 class="card-title mb-0">Edit Blog</h4>
                                                            </div><!--end col-->
                                                        </div>
                                                    </div>
                                                    <form action="{{ route('blog.update') }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{ $blog->id }}">
                                                        <div class="card-body">
                                                            <div class="form-group mb-3 row">
                                                                <div class="col-lg-6 col-xl-6">
                                                                    <label class="form-label">Title</label>
                                                                    <input class="form-control @error('title') is-invalid @enderror" type="text" name="title" placeholder="enter the title" value="{{ old('title') ? old('title') : $blog->title }}">
                                                                    @error('title')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                                <div class="col-lg-6 col-xl-6">
                                                                    <label class="form-label">Category</label>
                                                                    <div class="form-floating mb-3">
                                                                        <select class="form-select @error('category_id') is-invalid @enderror" id="categories-select" name="category_id">
                                                                            @foreach($categories as $category)
                                                                                <option value="{{ $category->id }}" {{ $blog->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                        <label for="categories-select">Select a category</label>
                                                                        @error('category_id')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Short Text</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <input class="form-control @error('short_text') is-invalid @enderror" value="{{ old('short_text') ? old('short_text') : $blog->short_text }}" name="short_text" placeholder="short text">
                                                                    @error('short_text')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Text</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <input type="hidden" name="text" id="text">
                                                                    <div class="form-control @error('text') is-invalid @enderror" id="quill-editor" style="height: 200px;">
                                                                        {!! old('text') ? old('text') : $blog->text !!}
                                                                    </div>
                                                                    @error('text')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Blog Image</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <div class="input-group">
                                                                        <span class="input-group-text"><i class="mdi mdi-image-edit"></i></span>
                                                                        <input type="file" class="form-control @error('photo') is-invalid @enderror" id="image" name="image" placeholder="Select a image" aria-describedby="basic-addon1">
                                                                        @error('image')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <img id="showImage" src="{{ (!empty($blog->image)) ? asset($blog->image) : url('backend/assets/images/no_image.jpg') }}" class="rounded-circle avatar-xxl img-thumbnail float-start" alt="user image">
                                                                </div>
                                                            </div>
                                                            <button type="submit" class="btn btn-primary">Save</button>
                                                        </div><!--end card-body-->
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <!-- Quill Editor Js -->
        <script src="{{asset('backend/assets/libs/quill/quill.core.js')}}"></script>
        <script src="{{asset('backend/assets/libs/quill/quill.min.js')}}"></script>
        <!-- Quill Demo Js -->
        <script src="{{asset('backend/assets/js/pages/quilljs.init.js')}}"></script>

        <script type="text/javascript">
            $(document).ready(function (){
                $('#image').change(function(e){
                    var reader = new FileReader();
                    reader.onload = function (e){
                        $('#showImage').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(e.target.files['0'])
                })
            })
        </script>

        <script>
            document.querySelector('form').addEventListener('submit', function (e) {
                var textarea = document.querySelector('#text');
                textarea.value = quill.root.innerHTML;
                if (quill.getText().trim() === '') {
                    textarea.value = '';
                }
            });
        </script>
    @endpush
@endsection
