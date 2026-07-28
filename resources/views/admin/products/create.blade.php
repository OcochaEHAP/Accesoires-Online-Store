@extends('layouts.admin')

@section('title', 'Create Product')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3>Create Product</h3>

        {{-- <a href="{{ route('products.index') }}" class="btn btn-outline-secondary"> --}}

            <i class="bi bi-arrow-left"></i>

            Back

        </a>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            {{-- <form action="{{ route('products.store') }}" method="POST"  enctype="multipart/form-data"> --}}

                @csrf

                <div class="row">

                    <!-- Name -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Product Name

                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            required>

                    </div>

                    <!-- SKU -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            SKU

                        </label>

                        <input
                            type="text"
                            name="sku"
                            class="form-control"
                            value="{{ old('sku') }}">

                    </div>

                    <!-- Cost Price -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Cost Price

                        </label>

                        <input
                            type="number"
                            step="0.01"
                            name="cost_price"
                            class="form-control"
                            value="{{ old('cost_price') }}"
                            required>

                    </div>

                    <!-- Sell Price -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Sell Price

                        </label>

                        <input
                            type="number"
                            step="0.01"
                            name="sell_price"
                            class="form-control"
                            value="{{ old('sell_price') }}"
                            required>

                    </div>

                    <!-- Stock -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Stock

                        </label>

                        <input
                            type="number"
                            name="stock"
                            class="form-control"
                            value="{{ old('stock',0) }}"
                            required>

                    </div>

                    <!-- Description -->

                    <div class="col-12 mb-3">

                        <label class="form-label">

                            Description

                        </label>

                        <textarea
                            name="description"
                            rows="5"
                            class="form-control">{{ old('description') }}</textarea>

                    </div>


                    {{-- Images  --}}

                    <hr class="my-4">

                    <h5 class="mb-3">
                        Product Images
                    </h5>

            <div class="mb-3">

                <div
                    id="dropZone"
                    class="border border-2 rounded text-center p-5 bg-light">

                    <i class="bi bi-cloud-arrow-up fs-1 text-primary"></i>

                    <h5 class="mt-3">
                        Drag & Drop Images Here
                    </h5>

                    <p class="text-muted">
                        or click the button below
                    </p>

                    <input
                        type="file"
                        name="images[]"
                        id="images"
                        class="d-none"
                        multiple
                        accept="image/*">

                    <button
                        type="button"
                        id="browseBtn"
                        class="btn btn-outline-primary">

                        Choose Images

                    </button>

                </div>

            </div>

            <div id="previewContainer" class="row g-3"></div>

                    <!-- Featured -->

                    <div class="col-md-3 mb-3">

                        <div class="form-check form-switch">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="is_featured"
                                value="1">

                            <label class="form-check-label">

                                Featured

                            </label>

                        </div>

                    </div>

                    <!-- Active -->

                    <div class="col-md-3 mb-3">

                        <div class="form-check form-switch">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="is_active"
                                value="1"
                                checked>

                            <label class="form-check-label">

                                Active

                            </label>

                        </div>

                    </div>

                </div>

                <hr>

                <div class="text-end">
{{--
                    <a href="{{ route('products.index') }}" --}}
                       class="btn btn-secondary">

                        Cancel

                    </a>

                    <button class="btn btn-primary">

                        <i class="bi bi-check-lg"></i>

                        Save Product

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


@endsection



@section('scripts')

<script>

const browseBtn = document.getElementById('browseBtn');
const input = document.getElementById('images');
const preview = document.getElementById('previewContainer');

browseBtn.addEventListener('click', () => input.click());

input.addEventListener('change', function () {

    preview.innerHTML = '';

    Array.from(this.files).forEach(file => {

        const reader = new FileReader();

        reader.onload = function (e) {

            const col = document.createElement('div');
            col.className = 'col-md-3';

            col.innerHTML = `
                <div class="card h-100">
                    <img
                        src="${e.target.result}"
                        class="card-img-top"
                        style="height:180px;object-fit:cover;">

                    <div class="card-body text-center">
                        <small class="text-truncate d-block">${file.name}</small>
                    </div>
                </div>
            `;

            preview.appendChild(col);

        };

        reader.readAsDataURL(file);

    });

});
</script>

@endsection
