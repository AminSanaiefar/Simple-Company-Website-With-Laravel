@extends('admin.admin_master')

@section('title', 'Edit review')

@section('content')
    @vite(['resources/js/app.js'])
    <div class="content-page">
        <div class="content">
            <!-- Start Content-->
            <div class="container-xxl">
                <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                    <div class="flex-grow-1">
                        <h4 class="fs-18 fw-semibold m-0">Edit Review</h4>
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
                                                                <h4 class="card-title mb-0">Edit Review</h4>
                                                            </div><!--end col-->
                                                        </div>
                                                    </div>
                                                    <form action="{{ route('reviews.update') }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{ $review->id }}">
                                                        <div class="card-body">
                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Name</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <input class="form-control @error('name') is-invalid @enderror" type="text" name="name" placeholder="enter the name" value="{{ old('name') ? old('name') : $review->name }}">
                                                                    @error('name')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Position</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <input class="form-control @error('position') is-invalid @enderror" value="{{ old('position') ? old('position') : $review->position }}" name="position" placeholder="position">
                                                                    @error('position')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">message</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <textarea class="form-control @error('message') is-invalid @enderror" name="message" placeholder="message">{{ old('message') ? old('message') : $review->message }}</textarea>
                                                                    @error('message')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">User Image</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <div class="input-group">
                                                                        <span class="input-group-text"><i class="mdi mdi-image-edit"></i></span>
                                                                        <input type="file" class="form-control @error('photo') is-invalid @enderror" id="image" name="image" placeholder="Select a photo" aria-describedby="basic-addon1">
                                                                        @error('image')
                                                                            <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <img id="showImage" src="{{ (!empty($review->image)) ? url($review->image) : url('backend/assets/images/no_image.jpg') }}" class="rounded-circle avatar-xxl img-thumbnail float-start" alt="user image">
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
