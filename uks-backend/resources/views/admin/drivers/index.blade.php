@extends('admin.layouts.app')
@section('content')

<div class="app-content-wrapper pt-13 pb-13">
    <div class="container">

        <!-- breadcrumb Start -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">

            <div>
                <h2 class="fw-semibold fs-7">
                    Drivers
                </h2>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">

                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">
                                Home
                            </a>
                        </li>

                        <li class="breadcrumb-item active">
                            All Drivers
                        </li>

                    </ol>
                </nav>

            </div>

        </div>
        <!-- breadcrumb end -->


        <!-- Table -->
        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="pure-card rounded-custom card-bg shadow-custom">
                        <div class="pure-card-header d-flex flex-wrap align-items-center justify-content-between gap-7">
                            <h3 class="pure-card-title d-flex align-items-center gap-2 m-0">
                                <span class="text-primary d-flex align-items-center">
                                    <i class="fa fa-users"></i>
                                </span>
                                All Drivers
                            </h3>
                        </div>
                        <div class="pure-card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="data-table">
                                    <thead>
                                        <tr>
                                            <th><input type="checkbox" class="form-check-input select-all"></th>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Mobile</th>
                                            <th>Email</th>
                                            <th>Gender</th>
                                            <th>Aadhar</th>
                                            <th>PAN</th>
                                            <th>DL</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($drivers as $key => $driver)
                                        <tr>
                                            <td><input type="checkbox" class="form-check-input row-checkbox" value="{{ $driver->id }}"></td>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $driver->name }}</td>
                                            <td>{{ $driver->contact }}</td>
                                            <td>{{ $driver->mail }}</td>
                                            <td>{{ $driver->gender ?? '-' }}</td>
                                            <!-- Aadhar Image -->
                                            <td>
                                                @if($driver->aadhar_image)
                                                <img src="{{ url('storage-file/'.$driver->aadhar_image) }}" width="60" style="border-radius:8px;">
                                                @else
                                                -
                                                @endif
                                            </td>
                                            <!-- PAN Image -->
                                            <td>
                                                @if($driver->pan_image)
                                                <img src="{{ url('storage-file/'.$driver->pan_image) }}" width="60" style="border-radius:8px;">
                                                @else
                                                -
                                                @endif
                                            </td>

                                            <!-- DL Image -->
                                            <td>
                                                @if($driver->dl_image)
                                                <img src="{{ url('storage-file/'.$driver->dl_image) }}" width="60" style="border-radius:8px;">
                                                @else
                                                -
                                                @endif
                                            </td>
                                            <td>
                                                <form action="{{ route('deliveryboys.changeStatus',$driver->id) }}" method="POST" class="status-form d-inline">
                                                    @csrf @method('PUT')
                                                    @if($driver->status == 1)
                                                        <button type="submit"class="btn btn-sm btn-success">
                                                            Active
                                                        </button>
                                                    @else
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            Inactive
                                                        </button>
                                                    @endif
                                                </form>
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
</div>
@endsection