@extends('layouts.app')

@section('title', $product->name)

@section('content')

<div class="container py-5">

    <div class="row g-5 align-items-start">

        {{-- ========================= --}}
        {{-- PRODUCT IMAGES --}}
        {{-- ========================= --}}

        <div class="col-lg-6">

            @if($product->images->isNotEmpty())

                {{-- Main image --}}
                <div class="rounded-4 overflow-hidden bg-dark mb-3">

                    <img
                        id="mainProductImage"
                        src="{{ asset('storage/products/' . $product->images->first()->image) }}"
                        alt="{{ $product->name }}"
                        class="w-100"
                        style="height: 500px; object-fit: cover;"
                    >

                </div>

                {{-- Thumbnails --}}
                <div class="d-flex gap-2 flex-wrap">

                    @foreach($product->images as $image)

                        <button
                            type="button"
                            class="border-0 bg-transparent p-0"
                            onclick="changeProductImage('{{ asset('storage/products/' . $image->image) }}')"
                        >

                            <img
                                src="{{ asset('storage/products/' . $image->image) }}"
                                alt="{{ $product->name }}"
                                class="rounded-3 border"
                                style="
                                    width: 80px;
                                    height: 80px;
                                    object-fit: cover;
                                "
                            >

                        </button>

                    @endforeach

                </div>

            @else

                <div
                    class="bg-dark rounded-4 d-flex align-items-center justify-content-center"
                    style="height: 500px;"
                >

                    <i class="bi bi-image fs-1 text-secondary"></i>

                </div>

            @endif

        </div>


        {{-- ========================= --}}
        {{-- PRODUCT INFORMATION --}}
        {{-- ========================= --}}

        <div class="col-lg-6">

            <p
                class="text-uppercase fw-semibold mb-2"
                style="
                    color: #a855f7;
                    text-shadow: 0 0 15px #a855f7;
                "
            >
                ErebusGear
            </p>

            <h1 class="display-5 fw-bold mb-3">
                {{ $product->name }}
            </h1>


            {{-- Description --}}

            <p class="text-secondary fs-5 mb-4">
                {{ $product->description }}
            </p>


            {{-- ========================= --}}
            {{-- VARIANTS --}}
            {{-- ========================= --}}

            @if($product->variants->count() > 1)

                <div class="mb-4">

                    <h5 class="fw-semibold mb-3">
                        Choisissez une variante
                    </h5>

                    <div
                        class="d-flex flex-wrap gap-2"
                        id="variantContainer"
                    >

                        @foreach($product->variants as $variant)

                            <button
                                type="button"
                                class="btn btn-outline-light variant-button"
                                data-id="{{ $variant->id }}"
                                data-price="{{ $variant->sell_price }}"
                                data-stock="{{ $variant->stock }}"
                            >

                                {{ $variant->name }}

                            </button>

                        @endforeach

                    </div>

                </div>

            @else

                <input
                    type="hidden"
                    id="selectedVariant"
                    value="{{ $product->variants->first()->id ?? '' }}"
                >

            @endif


            {{-- ========================= --}}
            {{-- PRICE --}}
            {{-- ========================= --}}

            @php
                $firstVariant = $product->variants->first();
            @endphp

            <div class="mb-3">

                <span
                    id="productPrice"
                    class="display-6 fw-bold text-primary"
                >

                    {{ number_format($firstVariant?->sell_price ?? 0, 0, ',', ' ') }}
                    DA

                </span>

            </div>


            {{-- ========================= --}}
            {{-- STOCK --}}
            {{-- ========================= --}}

            <div class="mb-4">

                <span
                    id="productStock"
                    class="text-secondary"
                >

                    @if(($firstVariant?->stock ?? 0) > 0)

                        Disponible en stock

                    @else

                        Rupture de stock

                    @endif

                </span>

            </div>


            {{-- ========================= --}}
            {{-- ADD TO CART --}}
            {{-- ========================= --}}

            <button
                type="button"
                id="addToCartButton"
                class="btn btn-primary btn-lg px-4"
                @disabled(($firstVariant?->stock ?? 0) <= 0)
            >

                <i class="bi bi-cart-plus me-2"></i>

                Ajouter au panier

            </button>

        </div>

    </div>

</div>


{{-- ========================= --}}
{{-- JAVASCRIPT --}}
{{-- ========================= --}}

<script>

    function changeProductImage(image) {

        document.getElementById('mainProductImage').src = image;

    }


    const variantButtons = document.querySelectorAll('.variant-button');

    const priceElement = document.getElementById('productPrice');

    const stockElement = document.getElementById('productStock');

    const addToCartButton = document.getElementById('addToCartButton');


    variantButtons.forEach(button => {

        button.addEventListener('click', function () {

            // Remove selection
            variantButtons.forEach(btn => {
                btn.classList.remove('active');
            });

            // Select current variant
            this.classList.add('active');


            // Price
            const price = Number(this.dataset.price);

            priceElement.textContent =
                new Intl.NumberFormat('fr-FR').format(price) + ' DA';


            // Stock
            const stock = Number(this.dataset.stock);

            if (stock > 0) {

                stockElement.textContent = 'Disponible en stock';

                addToCartButton.disabled = false;

            } else {

                stockElement.textContent = 'Rupture de stock';

                addToCartButton.disabled = true;

            }

        });

    });

</script>

@endsection
