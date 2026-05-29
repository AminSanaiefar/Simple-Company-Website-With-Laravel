@extends('admin.admin_master')

@section('title', 'Edit Question|Answer')

@section('content')
    @vite(['resources/js/app.js'])
    <div class="content-page">
        <div class="content">
            <!-- Start Content-->
            <div class="container-xxl">
                <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                    <div class="flex-grow-1">
                        <h4 class="fs-18 fw-semibold m-0">Question|Answer</h4>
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
                                                                <h4 class="card-title mb-0">Edit Question|Answer</h4>
                                                            </div><!--end col-->
                                                        </div>
                                                    </div>
                                                    <form action="{{ route('faq.update') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{ $faq->id }}">
                                                        <div class="card-body">
                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Question</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <input class="form-control @error('question') is-invalid @enderror" type="text" name="question" placeholder="enter the question" value="{{ old('question') ? old('question') : $faq->question }}">
                                                                    @error('question')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>

                                                            <div class="form-group mb-3 row">
                                                                <label class="form-label">Answer</label>
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <input class="form-control @error('answer') is-invalid @enderror" value="{{ old('answer') ? old('answer') : $faq->answer }}" name="answer" placeholder="answer">
                                                                    @error('answer')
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
@endsection
