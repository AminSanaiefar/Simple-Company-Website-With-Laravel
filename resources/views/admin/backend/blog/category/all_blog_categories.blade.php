@extends('admin.admin_master')

@section('title', 'All Blog Categories')

@push('styles')
    <!-- Datatables css -->
    <link href="{{ asset('backend/assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/libs/datatables.net-buttons-bs5/css/buttons.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/libs/datatables.net-keytable-bs5/css/keyTable.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/libs/datatables.net-select-bs5/css/select.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Sweet Alert -->
    <link href="{{ asset('backend/assets/sweet-alert/sweetalert2.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('content')
    <div class="content-page">
        <div class="content">
            <!-- Start Content-->
            <div class="container-xxl">
                <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
{{--                    <div class="flex-grow-1">--}}
{{--                        <h4 class="fs-18 fw-semibold m-0">All Reviews</h4>--}}
{{--                    </div>--}}
                </div>
                <!-- Datatables  -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">

                            <div class="card-header">
                                <h5 class="card-title mb-0">Blog Categories
                                    <span>
                                        <a type="button" data-bs-toggle="modal" data-bs-target=".bs-example-modal-center">
                                            <img class="mynusicon" src="{{ asset('frontend/assets/images/v1/plas.svg') }}" alt="">
                                        </a>
                                    </span>
                                </h5>

                            </div><!-- end card header -->

                            <div class="card-body">
                                <table id="datatable" class="table table-bordered dt-responsive table-responsive nowrap">
                                    <thead>
                                        <tr>
                                            <th>Sl</th>
                                            <th>Category</th>
                                            <th>Slug</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($categories as $key=> $category)
                                            <tr>
                                                <td>{{ $key+1 }}</td>
                                                <td>{{ Str::limit($category->name, 75, '...') }}</td>
                                                <td>{{ Str::limit($category->slug, 75, '...') }}</td>
                                                <td>
                                                    <a data-bs-toggle="modal" data-bs-target=".edit-blog-category-modal" data-url="{{ route('blog.category.edit', $category->id) }}" onclick="categoryEdit(this.dataset.url)" class="btn btn-success btn-large" style="width: 50%">Edit</a>
                                                    <button data-id="{{ $category->id }}" data-url="{{ route('blog.category.delete') }}" class="btn btn-danger btn-delete">Delete</button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div class="modal fade bs-example-modal-center" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add A New Blog Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <form id="validate-form" action="{{ route('blog.category.insert') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-xxl-6">
                                <div class="form-group">
                                    <label for="name" class="form-label">Category Name</label>
                                    <input type="text"
                                           class="form-control @error('name') is-invalid @enderror"
                                           id="name"
                                           name="name"
                                           required
                                           minlength="5"
                                           maxlength="25"
                                           data-msg-required="Name Required"
                                           data-msg-minlength="Name Should be at least 5 characters"
                                           data-msg-maxlength="Name Should be lower than 25 characters"
                                           value="{{ old('name') }}"
                                           placeholder="Enter name">
                                    @error('name')
                                        <span>
                                            <div class="text-danger">
                                                {{ $message }}
                                            </div>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add</button>
                    </div>
                </form>

            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div>

    <!-- Edit Category Modal -->
    <div class="modal fade edit-blog-category-modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Blog Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <form id="validate-form" action="{{ route('blog.category.update') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-xxl-6">
                                <div class="form-group">
                                    <input type="hidden" name="id" id="category_id">
                                    <label for="name" class="form-label">Category Name</label>
                                    <input type="text"
                                           class="form-control @error('name') is-invalid @enderror"
                                           id="category_name"
                                           name="name"
                                           required
                                           minlength="5"
                                           maxlength="25"
                                           data-msg-required="Name Required"
                                           data-msg-minlength="Name Should be at least 5 characters"
                                           data-msg-maxlength="Name Should be lower than 25 characters"
                                           value="{{ old('name') }}"
                                           placeholder="Enter name">
                                    @error('name')
                                        <span>
                                            <div class="text-danger">
                                                {{ $message }}
                                            </div>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        function categoryEdit(url) {
            $.ajax({
                type: 'GET',
                url: url,
                dataType: 'json',
                success: function(data) {
                    $("#category_name").val(data.name);
                    $("#category_id").val(data.id);
                }
            });
        }
    </script>
@endsection

@push('scripts')
    <!-- Datatables js -->
    <script src="{{ asset('backend/assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>

    <!-- dataTables.bootstrap5 -->
    <script src="{{ asset('backend/assets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('backend/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') }}"></script>

    <!-- Datatable Demo App Js -->
    <script src="{{ asset('backend/assets/js/pages/datatable.init.js') }}"></script>

    <!-- Sweet Alert -->
    <script src="{{ asset('backend/assets/sweet-alert/sweetalert2.js') }}"></script>
    <script src="{{ asset('backend/assets/sweet-alert/code-post.js') }}"></script>
@endpush
