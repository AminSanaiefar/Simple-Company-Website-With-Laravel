@extends('admin.admin_master')

@section('title', 'Edit Usability Item')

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
                                                                <h4 class="card-title mb-0">Edit Usability Item</h4>
                                                            </div><!--end col-->
                                                        </div>
                                                    </div>
                                                    <form action="{{ route('usability.items.update') }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{ $usabilityItem->id }}">
                                                        <div class="card-body">
                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Title</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <input class="form-control @error('title') is-invalid @enderror" type="text" name="title" placeholder="enter the title" value="{{ old('title') ? old('title') : $usabilityItem->title }}">
                                                                    @error('title')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Description</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <input class="form-control @error('description') is-invalid @enderror" value="{{ old('description') ? old('description') : $usabilityItem->description }}" name="description" placeholder="description">
                                                                    @error('description')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Icon</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <input class="form-control @error('icon') is-invalid @enderror" name="icon" placeholder="icon.svg" value="{{ old('icon') ? old('icon') : $usabilityItem->icon }}">
                                                                    @error('icon')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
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
