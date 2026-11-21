@extends('layouts.app')

@section('title', $product->name)

@section('content')

    <div class="container py-5">

        <div class="row g-5 align-items-start">

            {{-- ========================= --}}
            {{-- PRODUCT IMAGES --}}
            {{-- ========================= --}}

            <div class="col-lg-6">

                @if ($product->images->isNotEmpty())

                    {{-- Main image --}}
                    <div class="rounded-4 overflow-hidden bg-dark mb-3">

                        <img id="mainProductImage" src="{{ asset('storage/products/' . $product->images->first()->image) }}"
                            alt="{{ $product->name }}" class="w-100" style="height: 500px; object-fit: cover;">

                    </div>

                    {{-- Thumbnails --}}
                    <div class="d-flex gap-2 flex-wrap">

                        @foreach ($product->images as $image)
                            <button type="button" class="border-0 bg-transparent p-0"
                                onclick="changeProductImage('{{ asset('storage/products/' . $image->image) }}')">

                                <img src="{{ asset('storage/products/' . $image->image) }}" alt="{{ $product->name }}"
                                    class="rounded-3 border"
                                    style="
                                    width: 80px;
                                    height: 80px;
                                    object-fit: cover;
                                ">

                            </button>
                        @endforeach

                    </div>
                @else
                    <div class="bg-dark rounded-4 d-flex align-items-center justify-content-center" style="height: 500px;">

                        <i class="bi bi-image fs-1 text-secondary"></i>

                    </div>

                @endif

            </div>


            {{-- ========================= --}}
            {{-- PRODUCT INFORMATION --}}
            {{-- ========================= --}}

            <div class="col-lg-6">

                <p class="text-uppercase fw-semibold mb-2"
                    style="
                    color: #a855f7;
                    text-shadow: 0 0 15px #a855f7;
                ">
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
                {{-- PRICE --}}
                {{-- ========================= --}}

                <div class="mb-4">

                    <span class="display-6 fw-bold text-primary">
                        {{ number_format($product->sell_price, 0, ',', ' ') }}
                        DA
                    </span>

                </div>


                {{-- ========================= --}}
                {{-- ADD TO CART FORM --}}
                {{-- ========================= --}}

                <form action="{{ route('cart.add') }}" method="POST" id="productCartForm">

                    @csrf

                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <input type="hidden" name="quantity" value="1">


                    {{-- ========================= --}}
                    {{-- PRODUCT OPTIONS --}}
                    {{-- ========================= --}}


                    @if ($product->options->isNotEmpty())

                        <div class="p-4 rounded-4 mb-4" style="background: #111116; border: 1px solid #292532;">

                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="d-flex align-items-center justify-content-center rounded-3"
                                    style="width: 42px; height: 42px; background: rgba(168, 85, 247, .12); color: #a855f7;">
                                    <i class="bi bi-sliders2 fs-5"></i>
                                </div>

                                <div>
                                    <h5 class="fw-bold mb-1 text-white">
                                        Personnalisez votre produit
                                    </h5>
                                    <p class="text-secondary small mb-0">
                                        Choisissez les options qui vous conviennent
                                    </p>
                                </div>
                            </div>

                            @foreach ($product->options as $option)
                                <div class="mb-3">
                                    <label for="option_{{ $option->id }}"
                                        class="form-label text-white fw-semibold small mb-2">
                                        {{ $option->name }}
                                        <span style="color: #a855f7;">*</span>
                                    </label>

                                    <div class="position-relative">
                                        <select name="options[{{ $option->id }}]" id="option_{{ $option->id }}"
                                            class="form-select text-white rounded-3 py-3"
                                            style="
                            background-color: #1b1a22;
                            border: 1px solid #393442;
                            box-shadow: none;
                            cursor: pointer;
                        "
                                            required>
                                            <option value="" selected disabled>
                                                Choisir {{ $option->name }}
                                            </option>

                                            @foreach ($option->values as $value)
                                                <option value="{{ $value->id }}" @selected(old('options.' . $option->id) == $value->id)>
                                                    {{ $value->value }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endforeach

                            <div class="d-flex align-items-center gap-2 mt-3 pt-3" style="border-top: 1px solid #292532;">
                                <i class="bi bi-info-circle text-secondary"></i>
                                <small class="text-secondary">
                                    Veuillez sélectionner toutes les options avant d'ajouter au panier.
                                </small>
                            </div>

                        </div>

                    @endif


                    {{-- ========================= --}}
                    {{-- ACTION BUTTONS --}}
                    {{-- ========================= --}}

                    <div class="d-flex flex-wrap gap-2">

                        {{-- ADD TO CART --}}
                        <button type="submit" name="redirect" value="stay" id="addToCartButton"
                            class="btn btn-primary btn-lg px-4">

                            <i class="bi bi-cart-plus me-2"></i>
                            Ajouter au panier

                        </button>


                        {{-- BUY NOW --}}
                        <button type="submit" name="redirect" value="cart" id="buyNowButton"
                            class="btn btn-outline-primary btn-lg px-4">

                            Acheter maintenant

                        </button>

                    </div>

                </form>


                {{-- CART LINK --}}
                <div class="mt-4">

                    <a href="{{ route('cart.index') }}" class="btn btn-erebus-outline">

                        <i class="bi bi-cart3"></i>
                        Panier

                    </a>

                </div>


                {{-- SUCCESS MESSAGE --}}
                <div id="cartMessage" class="mt-3"></div>

            </div>

        </div>

    </div>


    {{-- ========================= --}}
    {{-- JAVASCRIPT --}}
    {{-- ========================= --}}

    <script>
        // ==========================
        // PRODUCT IMAGE
        // ==========================

        function changeProductImage(image) {

            document.getElementById('mainProductImage').src = image;

        }


        // ==========================
        // ADD TO CART (AJAX)
        // ==========================

        const productCartForm = document.getElementById('productCartForm');

        productCartForm.addEventListener('submit', async function(event) {

            const submitButton = event.submitter;

            // Buy Now uses normal form submission.
            // CartController will redirect to the cart.
            if (submitButton.value === 'cart') {
                return;
            }

            // Only intercept the Add to Cart button.
            event.preventDefault();

            const button = submitButton;
            const originalContent = button.innerHTML;

            button.disabled = true;

            const formData = new FormData(productCartForm);

            formData.set('redirect', 'stay');

            try {

                const response = await fetch(productCartForm.action, {

                    method: 'POST',

                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },

                    body: formData

                });

                const data = await response.json();

                if (!response.ok) {

                    let message = data.message || 'Une erreur est survenue.';

                    if (data.errors) {
                        message = Object.values(data.errors).flat().join('<br>');
                    }

                    throw new Error(message);
                }

                // Success
                button.innerHTML = `
            <i class="bi bi-check-lg me-2"></i>
            Ajouté au panier
        `;

                showCartMessage(data.message, 'success');

                // Restore button
                setTimeout(() => {

                    button.innerHTML = originalContent;
                    button.disabled = false;

                }, 1500);

            } catch (error) {

                showCartMessage(error.message, 'danger');

                button.innerHTML = originalContent;
                button.disabled = false;

            }

        });


        // ==========================
        // CART MESSAGE
        // ==========================

        function showCartMessage(message, type) {

            const messageElement = document.getElementById('cartMessage');

            messageElement.innerHTML = `
        <div class="alert alert-${type}">
            <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
            ${message}
        </div>
    `;

            if (type === 'success') {

                setTimeout(() => {
                    messageElement.innerHTML = '';
                }, 3000);

            }

        }
    </script>

@endsection
