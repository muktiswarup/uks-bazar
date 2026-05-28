@extends('vendor.layouts.app')

@section('content')
<div class="app-content-wrapper pt-13 pb-13">
    <div class="container">
        <div class="page-header pb-7 d-flex justify-content-between align-items-center">
            <h2 class="fw-semibold fs-7">Edit Addon: {{ $addon->name }}</h2>
        </div>

        <div class="row">
            <div class="col-lg-12 mx-auto">
                <div class="pure-card rounded-custom card-bg shadow-custom p-4">
                    @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('addons.update', $addon->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')

                        <div class="row g-4 p-5">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Category</label>
                                <select name="category_id" class="form-select" required>
                                    @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $addon->addon_category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">Addon Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $addon->name) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Price (₹)</label>
                                <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $addon->price) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Status</label>
                                <select name="status" class="form-select">
                                    <option value="1" {{ $addon->status == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $addon->status == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>

                            <!-- Current Images Section -->
                            <div class="col-12 mt-3">
                                <label class="form-label fw-bold d-block">Existing Images</label>
                                <div class="d-flex flex-wrap gap-3">
                                    @foreach($addon->images as $img)
                                    <div class="position-relative">
                                        <img src="{{ url('storage-file/' . $img->image) }}" width="100" height="100" class="rounded border object-fit-cover">
                                        <form action="{{ route('addons.image.delete', $img->id) }}" method="POST" onsubmit="return confirm('Delete this image?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-danger btn-sm position-absolute top-0 end-0 p-1">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-12 mt-3">
                                <label class="form-label fw-bold">Upload More Images</label>
                                <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary px-5 py-2">Update Addon</button>
                                <a href="{{ route('addons.index') }}" class="btn btn-light px-4 py-2 border">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection