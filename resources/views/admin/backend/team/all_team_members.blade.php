@extends('admin.admin_master')

@section('title', 'All Team Members')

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
                                <h5 class="card-title mb-0">Team
                                    <span>
                                        <a href="{{ route('team.add') }}">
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
                                            <th>Name</th>
                                            <th>Position</th>
                                            <th>Image</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($teamMembers as $key=> $TeamMember)
                                            <tr>
                                                <td>{{ $key+1 }}</td>
                                                <td>{{ $TeamMember->name }}</td>
                                                <td>{{ $TeamMember->position }}</td>
                                                <td><img src="{{ asset($TeamMember->image) }}" alt="{{ $TeamMember->name }} image" style="width: 60px; height: 60px"></td>
                                                <td>
                                                    <a href="{{ route('team.edit', $TeamMember->id) }}" class="btn btn-success btn-large" style="width: 50%">Edit</a>
                                                    <button data-id="{{ $TeamMember->id }}" data-url="{{ route('team.delete') }}" class="btn btn-danger btn-delete">Delete</button>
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
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
