@extends('admin.admin_master')

@section('title', 'Add Team')

@section('content')
    @vite(['resources/js/app.js'])
    <div class="content-page">
        <div class="content">
            <!-- Start Content-->
            <div class="container-xxl">
                <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                    <div class="flex-grow-1">
                        <h4 class="fs-18 fw-semibold m-0">Team</h4>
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
                                                                <h4 class="card-title mb-0">Add A Team Member</h4>
                                                            </div><!--end col-->
                                                        </div>
                                                    </div>
                                                    <form id="validate-form" action="{{ route('team.insert') }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <div class="card-body">
                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Name</label>
                                                                <div class="form-group col-lg-12 col-xl-12">
                                                                    <input class="form-control @error('name') is-invalid @enderror"
                                                                        required
                                                                        type="text"
                                                                        name="name"
                                                                        placeholder="enter the name"
                                                                        value="{{ old('name') }}"
                                                                        data-msg-required="Name required."
                                                                    >
                                                                    @error('name')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Position</label>
                                                                <div class="form-group col-lg-12 col-xl-12">
                                                                    <input class="form-control @error('position') is-invalid @enderror"
                                                                        value="{{ old('position') }}"
                                                                        name="position"
                                                                        placeholder="position"
                                                                        required
                                                                        data-msg-required="position required"
                                                                    >
                                                                    @error('position')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Image</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <div class="form-group input-group">
                                                                        <span class="input-group-text"><i class="mdi mdi-image-edit"></i></span>
                                                                        <input type="file"
                                                                            class="form-control @error('photo') is-invalid @enderror"
                                                                            id="image" name="image" placeholder="Select a photo"
                                                                            aria-describedby="basic-addon1"
                                                                            required
                                                                            data-msg-required="image required"
                                                                        >
                                                                        @error('image')
                                                                            <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <img id="showImage" src="{{ url('backend/assets/images/no_image.jpg') }}" class="rounded-circle avatar-xxl img-thumbnail float-start" alt="user image">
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
