@extends('admin.admin_master')
@section('title', 'Profile')
@section('content')
    @vite(['resources/js/app.js'])
    <div class="content-page">
        <div class="content">
            <!-- Start Content-->
            <div class="container-xxl">
                <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                    <div class="flex-grow-1">
                        <h4 class="fs-18 fw-semibold m-0">Profile</h4>
                    </div>
                    <div class="text-end">
                        <ol class="breadcrumb m-0 py-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Components</a></li>
                            <li class="breadcrumb-item active">Profile</li>
                        </ol>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">

                            <div class="card-body">
                                <div class="align-items-center">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ (!empty($userData->photo)) ? url('upload/users_images/'.$userData->photo) : url('backend/assets/images/no_image.jpg') }}" class="rounded-circle avatar-xxl img-thumbnail float-start" alt="image profile">

                                        <div class="overflow-hidden ms-4">
                                            <h4 class="m-0 text-dark fs-20">{{ $userData->name }}</h4>
                                            <p class="my-1 text-muted fs-16">{{ $userData->email }}</p>
                                         </div>
                                    </div>
                                </div>
                                <div class="tab-pane pt-4" id="profile_setting" role="tabpanel">
                                    <div class="row">

                                        <div class="row">
                                            <div class="col-lg-6 col-xl-6">
                                                <div class="card border mb-0">

                                                    <div class="card-header">
                                                        <div class="row align-items-center">
                                                            <div class="col">
                                                                <h4 class="card-title mb-0">Personal Information</h4>
                                                            </div><!--end col-->
                                                        </div>
                                                    </div>
                                                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <div class="card-body">
                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Name</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <input class="form-control" type="text" name="name" value="{{ $userData->name }}">
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Contact Phone</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <div class="input-group">
                                                                        <span class="input-group-text"><i class="mdi mdi-phone-outline"></i></span>
                                                                        <input class="form-control" type="text" placeholder="Phone" aria-describedby="basic-addon1" name="phone" value="{{ $userData->phone }}">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Email Address</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <div class="input-group">
                                                                        <span class="input-group-text"><i class="mdi mdi-email"></i></span>
                                                                        <input type="email" class="form-control" name="email" value="{{ $userData->email }}" placeholder="Email" aria-describedby="basic-addon1">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Address</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <textarea class="form-control" name="address" id="validationTextarea" placeholder="Your address">{{ $userData->address }}</textarea>
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Profile Photo</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <div class="input-group">
                                                                        <span class="input-group-text"><i class="mdi mdi-image-edit"></i></span>
                                                                        <input type="file" class="form-control" id="image" name="photo" placeholder="Select a photo" aria-describedby="basic-addon1">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <img id="showImage" src="{{ (!empty($userData->photo)) ? url('upload/users_images/'.$userData->photo) : url('backend/assets/images/no_image.jpg') }}" class="rounded-circle avatar-xxl img-thumbnail float-start" alt="image profile">
                                                                </div>
                                                            </div>
                                                            <button type="submit" class="btn btn-primary">Update Profile</button>
                                                        </div><!--end card-body-->
                                                    </form>
                                                </div>
                                            </div>

                                            <div class="col-lg-6 col-xl-6">
                                                <div class="card border mb-0">
                                                    <div class="card-header">
                                                        <div class="row align-items-center">
                                                            <div class="col">
                                                                <h4 class="card-title mb-0">Change Password</h4>
                                                            </div><!--end col-->
                                                        </div>
                                                    </div>
                                                        <div class="card-body mb-0">
                                                            <form action="{{ route('profile.update.password') }}" method="POST">
                                                                @csrf
                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Old Password</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <input value="{{ old('old_password') }}" class="form-control @error('old_password') is-invalid @enderror" type="password" name="old_password" placeholder="Old Password">
                                                                        @error('old_password')
                                                                            <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">New Password</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <input value="{{ old('new_password') }}" class="form-control @error('new_password') is-invalid @enderror" type="password" name="new_password" placeholder="New Password">
                                                                        @error('new_password')
                                                                            <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="form-group mb-3 row">
                                                                    <label class="form-label">Confirm Password</label>
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <input value="{{ old('confirm_password') }}" class="form-control @error('confirm_password') is-invalid @enderror" type="password" name="confirm_password" placeholder="Confirm Password">
                                                                        @error('confirm_password')
                                                                            <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row">
                                                                    <div class="col-lg-12 col-xl-12">
                                                                        <button type="submit" class="btn btn-primary">Change Password</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div><!--end card-body-->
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
