@extends('admin.layouts.app')
@section('content')

<div class="app-content-wrapper py-20 pb-13">
    <div class="container">

        <!-- Header -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">

            <div>
                <h2 class="fw-semibold fs-7">
                    View Page
                </h2>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">

                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">
                                Home
                            </a>
                        </li>

                        <li class="breadcrumb-item active">
                            View Page
                        </li>

                    </ol>
                </nav>
            </div>

            <div>
                <a href="{{ route('pages.edit',$page->id) }}"
                    class="btn btn-primary">

                    Edit Page

                </a>
            </div>

        </div>



        <div class="page-content">

            <div class="row gy-5 mb-5">


                <!-- Page Info -->

                <div class="col-md-12 col-lg-8">

                    <div class="pure-card rounded-custom card-bg shadow-custom">

                        <div class="pure-card-header">

                            <h3 class="pure-card-title m-0">
                                Page Information
                            </h3>

                        </div>



                        <div class="pure-card-body">

                            <div class="row gy-5">


                                <!-- Page Name -->

                                <div class="col-md-12">

                                    <label class="form-label fw-bold">
                                        Page Name
                                    </label>

                                    <p class="form-control bg-light">
                                        {{ $page->page_name }}
                                    </p>

                                </div>



                                <!-- Page Description -->

                                <div class="col-md-12">

                                    <label class="form-label fw-bold">
                                        Page Description
                                    </label>

                                    <div class="border p-3 rounded bg-light">

                                        {!! $page->page_description !!}

                                    </div>

                                </div>



                                <!-- Meta Title -->

                                <div class="col-md-12">

                                    <label class="form-label fw-bold">
                                        Meta Title
                                    </label>

                                    <p class="form-control bg-light">
                                        {{ $page->meta_title ?? '-' }}
                                    </p>

                                </div>



                                <!-- Meta Description -->

                                <div class="col-md-12">

                                    <label class="form-label fw-bold">
                                        Meta Description
                                    </label>

                                    <div class="border p-3 rounded bg-light">

                                        {{ $page->meta_description ?? '-' }}

                                    </div>

                                </div>



                                <!-- Meta Keywords -->

                                <div class="col-md-12">

                                    <label class="form-label fw-bold">
                                        Meta Keywords
                                    </label>

                                    <div class="border p-3 rounded bg-light">

                                        {{ $page->meta_keywords ?? '-' }}

                                    </div>

                                </div>


                            </div>

                        </div>

                    </div>

                </div>



                <!-- Image -->

                <div class="col-md-12 col-lg-4">

                    <div class="pure-card rounded-custom card-bg shadow-custom">

                        <div class="pure-card-header">

                            <h3 class="pure-card-title m-0">
                                Page Image
                            </h3>

                        </div>



                        <div class="pure-card-body text-center">

                            @if($page->image)

                            <img src="{{ url('storage-file/'.$page->image) }}"
                                class="img-fluid rounded"
                                style="max-height:300px;">

                            @else

                            <img src="{{ asset('assets/image/product/product-1.jpg') }}"
                                class="img-fluid rounded"
                                style="max-height:300px;">

                            @endif

                        </div>

                    </div>

                </div>



            </div>

        </div>

    </div>

</div>

@endsection