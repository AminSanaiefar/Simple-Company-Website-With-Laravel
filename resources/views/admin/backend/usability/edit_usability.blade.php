@extends('admin.admin_master')

@section('title', 'Edit Usability')

@section('content')
    @vite(['resources/js/app.js'])
    <div class="content-page">
        <div class="content">
            <!-- Start Content-->
            <div class="container-xxl">
                <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                    <div class="flex-grow-1">
                        <h4 class="fs-18 fw-semibold m-0">Usability</h4>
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
                                                                <h4 class="card-title mb-0">Edit Usability</h4>
                                                            </div><!--end col-->
                                                        </div>
                                                    </div>
                                                    <form action="{{ route('usability.update') }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{ $usability->id }}">
                                                        <div class="card-body">
                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">title</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <input class="form-control @error('title') is-invalid @enderror" type="text" name="title" placeholder="enter the title" value="{{ old('title') ? old('title') : $usability->title }}">
                                                                    @error('title')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Description</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <input class="form-control @error('description') is-invalid @enderror" value="{{ old('description') ? old('description') : $usability->description }}" name="description" placeholder="description">
                                                                    @error('description')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Video Link</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <input class="form-control @error('video_link') is-invalid @enderror" value="{{ old('video_link') ? old('video_link') : $usability->video_link }}" name="video_link" placeholder="https://youtube.com/">
                                                                    @error('video_link')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Link</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <input class="form-control @error('link') is-invalid @enderror" value="{{ old('link') ? old('link') : $usability->link }}" name="link" placeholder="link">
                                                                    @error('link')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">link Text</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <input class="form-control @error('link_text') is-invalid @enderror" value="{{ old('link_text') ? old('link_text') : $usability->link_text }}" name="link_text" placeholder="link text">
                                                                    @error('description')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Clarify Image</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <div class="input-group">
                                                                        <span class="input-group-text"><i class="mdi mdi-image-edit"></i></span>
                                                                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" placeholder="Select a photo" aria-describedby="basic-addon1">
                                                                        @error('image')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <img id="showImage" src="{{ (!empty($usability->image)) ? url($usability->image) : url('backend/assets/images/no_image.jpg') }}" class="rounded-circle avatar-xxl img-thumbnail float-start" alt="clarify image">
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
    @endpush
@endsection
