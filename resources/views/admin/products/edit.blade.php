@extends('layouts.admin')

@section('title', 'Create Product')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3>Create Product</h3>

        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left"></i>

            Back

        </a>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <form action="{{ route('products.update', $product) }}" method="POST"  enctype="multipart/form-data">

                @csrf
                @method('PUT')
                <div class="row">

                    <!-- Name -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Product Name

                        </label>

                        <input
                            data-name-input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $product->name) }}"
                            required>

                    </div>

                    <!-- SKU -->



                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            SKU

                        </label>

                        <input
                        required
                            type="text"
                            name="sku"
                            class="form-control"
                            value="{{ old('sku', $product->sku) }}">

                    </div>






                            <div class="col-12 mb-3">

                                <label class="form-label">

                                    Description

                                </label>

                                <textarea
                                    name="description"
                                    rows="5"
                                    class="form-control">{{ old('description', $product->description) }}</textarea>

                            </div>

                        <div data-variants-section hidden>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                Product Variants
            </h5>

            <button
                type="button"
                class="btn btn-primary btn-sm"
                data-add-variant>

                <i class="bi bi-plus-lg me-1"></i>
                Add Variant

            </button>

        </div>

        <div class="card-body">

            <div data-variants-container></div>

        </div>

    </div>

</div>

                        {{-- variant row template --}}
<div id="variants-container">

@foreach($product->variants as $index => $variant)

<div class="card variant-card mb-3">

    <div class="card-header d-flex justify-content-between">

        {{ $variant->name }}

        @if ($index != 0)

        <button
                    type="button"
                    class="btn btn-sm btn-outline-danger remove-variant">

                    Remove

                </button>
        @endif

    </div>

            <div class="card-body">

                <div class="row">
                    <input
                type="hidden"
                name="variants[{{ $index }}][id]"
                value="{{ $variant->id }}">
                    <div class="col-md-6">

                         <input
            type="text"
            class="form-control mb-2"
            name="variants[{{ $index }}][name]"
            value="{{ old("variants.$index.name", $variant->name) }}">

                    </div>

                    <div class="col-md-2">

                        <input
            type="number"
            class="form-control mb-2"
            name="variants[{{ $index }}][cost_price]"
            value="{{ old("variants.$index.cost_price", $variant->cost_price) }}">

                    </div>

                    <div class="col-md-2">

                         <input
            type="number"
            class="form-control mb-2"
            name="variants[{{ $index }}][sell_price]"
            value="{{ old("variants.$index.sell_price", $variant->sell_price) }}">

                    </div>

                    <div class="col-md-2">

                        <input
            type="number"
            class="form-control"
            name="variants[{{ $index }}][stock]"
            value="{{ old("variants.$index.stock", $variant->stock) }}">

                    </div>

                </div>

            </div>




</div>

@endforeach

</div>
<button
    type="button"
    id="addVariant"
    class="btn btn-primary">

    + Add Variant

</button>

<div id="deletedVariants"></div>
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


                        </div>

                        <hr>

                        <div class="text-end">

                            <a href="{{ route('products.index') }}"
                            class="btn btn-secondary">

                                Cancel

                            </a>

                            <button class="btn btn-primary">

                                <i class="bi bi-check-lg"></i>

                                Update Product

                            </button>

                        </div>

                    </form>





                <div class="card shadow-sm mb-4">

    <div class="card-header">
        <h5 class="mb-0">
            Product Images
        </h5>
    </div>

    <div class="card-body">

        @if($product->images->count())

            <div class="row g-3">

                @foreach($product->images as $image)

<div id="image-{{ $image->id }}" class="col-md-3">
    <div class="card">

        <img
            src="{{ asset('storage/app/public/products/' . $image->image) }}"
            class="card-img-top"
            style="height:180px; object-fit:cover;"
        >

        <div class="card-body text-center">

            <button
                type="button"
                class="btn btn-sm btn-outline-danger delete-image"
                data-url="{{ route('products.images.destroy', [$product, $image]) }}"
                data-id="{{ $image->id }}"
            >
                <i class="bi bi-trash"></i>
                Delete
            </button>

        </div>
    </div>
</div>
                    @endforeach

            </div>

        @else

            <div class="text-center text-muted py-4">

                <i class="bi bi-image fs-1"></i>

                <p class="mb-0 mt-2">
                    No images uploaded.
                </p>

            </div>

        @endif

    </div>

</div>

        </div>

    </div>

</div>


@endsection



@section('scripts')

<script>



let variantIndex = {{ $product->variants->count() }};

document.getElementById('addVariant').addEventListener('click', function () {

    const html = `
        <div class="card mb-3 variant-card">

            <div class="card-header d-flex justify-content-between">

                <strong>New Variant</strong>

                <button
                    type="button"
                    class="btn btn-sm btn-outline-danger remove-variant">

                    Remove

                </button>

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6">

                        <input
                            class="form-control"
                            placeholder="Name"
                            name="variants[${variantIndex}][name]">

                    </div>

                    <div class="col-md-2">

                        <input
                            class="form-control"
                            placeholder="Cost"
                            name="variants[${variantIndex}][cost_price]">

                    </div>

                    <div class="col-md-2">

                        <input
                            class="form-control"
                            placeholder="Sell"
                            name="variants[${variantIndex}][sell_price]">

                    </div>

                    <div class="col-md-2">

                        <input
                            class="form-control"
                            placeholder="Stock"
                            name="variants[${variantIndex}][stock]">

                    </div>

                </div>

            </div>

        </div>
    `;

    document
        .getElementById('variants-container')
        .insertAdjacentHTML('beforeend', html);

    variantIndex++;

});

document.addEventListener('click', function (e) {

    if (!e.target.classList.contains('remove-variant')) {
        return;
    }

    const card = e.target.closest('.variant-card');

    const hiddenInput = card.querySelector('input[name$="[id]"]');


    if (hiddenInput) {

        document
            .getElementById('deletedVariants')
            .insertAdjacentHTML(
                'beforeend',
                `<input type="hidden" name="deleted_variants[]" value="${hiddenInput.value}">`
            );

    }

    card.remove();

});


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






document.querySelectorAll('.delete-image').forEach(button => {

    button.addEventListener('click', async function () {

        const url = this.dataset.url;
        const imageId = this.dataset.id;


        const response = await fetch(url, {

            method: 'DELETE',

            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }

        });



            document
                .getElementById(`image-${imageId}`)
                .remove();



    });

});




</script>

@endsection
<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '3962062090596568');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=3962062090596568&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
