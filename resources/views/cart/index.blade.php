@extends('layouts.app')

@section('title', 'Panier')

@section('content')

    <div class="container py-5">

        {{-- TITLE --}}
        <div class="mb-5">
            <p class="text-uppercase fw-semibold mb-2" style="color: #a020f0;">
                ErebusGear
            </p>

            <h1 class="fw-bold">Votre panier</h1>
        </div>

        {{-- EMPTY CART --}}
        @if ($cart->items->isEmpty())

            <div class="text-center py-5">

                <i class="bi bi-cart-x display-1 text-secondary"></i>

                <h3 class="fw-bold mt-4">
                    Votre panier est vide
                </h3>

                <p class="text-secondary">
                    Découvrez nos produits et trouvez ce qu'il vous faut.
                </p>

                <a href="{{ route('products.store.index') }}" class="btn btn-primary mt-3 px-4">
                    Découvrir les produits
                </a>

            </div>
        @else
            <div class="row g-4">

                {{-- CART ITEMS --}}
                <div class="col-lg-8">

                    @foreach ($cart->items as $item)
                        @php
                            $product = $item->product;
                            $image = $product?->images->first();
                        @endphp

                        @if ($product)
                            <div class="card border-0 shadow-sm rounded-4 mb-3 cart-item"
                                data-item-id="{{ $item->id }}">

                                <div class="card-body p-3">

                                    <div class="row align-items-center g-3">

                                        {{-- IMAGE --}}
                                        <div class="col-4 col-md-2">

                                            @if ($image)
                                                <img src="{{ asset('storage/products/' . $image->image) }}"
                                                    alt="{{ $product->name }}" class="img-fluid rounded-3"
                                                    style="
                                                    width: 100px;
                                                    height: 100px;
                                                    object-fit: cover;
                                                ">
                                            @else
                                                <div class="bg-light rounded-3 d-flex
                                                        align-items-center justify-content-center"
                                                    style="width: 100px; height: 100px;">

                                                    <i class="bi bi-image text-secondary fs-3"></i>

                                                </div>
                                            @endif

                                        </div>

                                        {{-- PRODUCT INFO --}}
                                        <div class="col-8 col-md-4">

                                            <h5 class="fw-bold mb-1">
                                                {{ $product->name }}
                                            </h5>

                                            {{-- SELECTED OPTIONS --}}
                                            @if (!empty($item->selected_options))
                                                <div class="mt-2">

                                                    @foreach ($item->selected_options as $name => $value)
                                                        <div class="small text-secondary">
                                                            {{ $name }}:
                                                            <span class="text-dark fw-semibold">
                                                                {{ $value }}
                                                            </span>
                                                        </div>
                                                    @endforeach

                                                </div>
                                            @endif

                                            <div class="mt-2">
                                                <span class="fw-semibold">
                                                    {{ number_format($item->price, 0, ',', ' ') }}
                                                    DA
                                                </span>
                                            </div>

                                        </div>

                                        {{-- QUANTITY --}}
                                        <div class="col-6 col-md-3">

                                            <form action="{{ route('cart.update', $item->id) }}" method="POST"
                                                class="quantity-form d-flex align-items-center">

                                                @csrf
                                                @method('PUT')

                                                <button type="button" class="btn btn-outline-secondary quantity-btn"
                                                    data-action="decrease">
                                                    −
                                                </button>

                                                <input type="number" name="quantity" value="{{ $item->quantity }}"
                                                    min="1" class="form-control text-center mx-1 quantity-input"
                                                    style="width: 60px;">

                                                <button type="button" class="btn btn-outline-secondary quantity-btn"
                                                    data-action="increase">
                                                    +
                                                </button>

                                            </form>

                                        </div>

                                        {{-- TOTAL + DELETE --}}
                                        <div class="col-6 col-md-3 text-md-end">

                                            <div class="fw-bold mb-2 line-total" data-item-id="{{ $item->id }}">
                                                {{ number_format($item->line_total, 0, ',', ' ') }} DA
                                            </div>

                                            <form action="{{ route('cart.remove', $item->id) }}" method="POST"
                                                class="remove-item-form">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash me-1"></i>
                                                    Supprimer
                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                </div>

                            </div>
                        @endif
                    @endforeach

                    {{-- CLEAR CART --}}
                    <div class="text-end mt-3">

                        <form action="{{ route('cart.clear') }}" method="POST">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-link text-danger text-decoration-none">
                                Vider le panier
                            </button>

                        </form>

                    </div>

                </div>

                {{-- SUMMARY --}}
                <div class="col-lg-4">

                    <div class="card border-0 shadow-sm rounded-4">

                        <div class="card-body p-4">

                            <h4 class="fw-bold mb-4">Résumé</h4>

                            <div class="d-flex justify-content-between mb-3">

                                <span class="text-secondary">Articles</span>

                                <span id="cartTotalItems">
                                    {{ $cart->total_items }}
                                </span>

                            </div>

                            <div class="d-flex justify-content-between mb-3">

                                <span class="text-secondary">Sous-total</span>

                                <span id="cartSubtotal" class="fw-semibold">
                                    {{ number_format($cart->subtotal, 0, ',', ' ') }} DA
                                </span>

                            </div>

                            <hr>

                            <div class="d-flex justify-content-between mb-4">

                                <span class="fw-bold">Total</span>

                                <span id="cartTotal" class="fw-bold fs-4" style="color: #a020f0;">
                                    {{ number_format($cart->subtotal, 0, ',', ' ') }} DA
                                </span>

                            </div>

                            {{-- CHECKOUT --}}
                            <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 py-3">
                                Passer la commande
                            </a>

                            <p class="text-center text-secondary small mt-3 mb-0">
                                Paiement à la livraison
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        @endif

    </div>


    <script>
        // ==========================
        // QUANTITY CONTROLS
        // ==========================

        document.querySelectorAll('.quantity-form').forEach(form => {

            const input = form.querySelector('.quantity-input');

            form.querySelectorAll('.quantity-btn').forEach(button => {

                button.addEventListener('click', async function() {

                    let quantity = parseInt(input.value) || 1;

                    if (this.dataset.action === 'increase') {
                        quantity++;
                    }

                    if (this.dataset.action === 'decrease') {
                        quantity--;
                    }

                    quantity = Math.max(quantity, 1);

                    input.value = quantity;

                    await updateCart(form, quantity);

                });

            });

            input.addEventListener('change', async function() {

                let quantity = parseInt(this.value) || 1;

                quantity = Math.max(quantity, 1);

                this.value = quantity;

                await updateCart(form, quantity);

            });

        });


        // ==========================
        // UPDATE CART
        // ==========================

        async function updateCart(form, quantity) {
            const formData = new FormData(form);

            formData.set('quantity', quantity);

            try {

                const response = await fetch(form.action, {

                    method: 'POST',

                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },

                    body: formData

                });

                if (!response.ok) {
                    throw new Error('Erreur lors de la mise à jour.');
                }

                const data = await response.json();

                // Update line total
                const lineTotal = document.querySelector(
                    `.line-total[data-item-id="${data.item.id}"]`
                );

                if (lineTotal) {
                    lineTotal.textContent =
                        new Intl.NumberFormat('fr-FR').format(data.item.line_total) +
                        ' DA';
                }

                // Update subtotal and total
                const formattedSubtotal =
                    new Intl.NumberFormat('fr-FR').format(data.cart.subtotal) +
                    ' DA';

                const subtotal = document.getElementById('cartSubtotal');
                const total = document.getElementById('cartTotal');

                if (subtotal) subtotal.textContent = formattedSubtotal;
                if (total) total.textContent = formattedSubtotal;

                // Update item count
                const totalItems = document.getElementById('cartTotalItems');

                if (totalItems) {
                    totalItems.textContent = data.cart.total_items;
                }

            } catch (error) {

                console.error(error);
                alert('Impossible de mettre à jour le panier.');

            }
        }


        // ==========================
        // REMOVE ITEMS
        // ==========================

        document.querySelectorAll('.remove-item-form').forEach(form => {

            form.addEventListener('submit', async function(event) {

                event.preventDefault();

                const cartItem = form.closest('.cart-item');

                try {

                    const response = await fetch(form.action, {

                        method: 'POST',

                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },

                        body: new FormData(form)

                    });

                    if (!response.ok) {
                        throw new Error('Erreur lors de la suppression.');
                    }

                    const data = await response.json();

                    cartItem.remove();

                    // Update subtotal and total
                    const formattedSubtotal =
                        new Intl.NumberFormat('fr-FR').format(data.cart.subtotal) +
                        ' DA';

                    const subtotal = document.getElementById('cartSubtotal');
                    const total = document.getElementById('cartTotal');

                    if (subtotal) subtotal.textContent = formattedSubtotal;
                    if (total) total.textContent = formattedSubtotal;

                    // Update item count
                    const totalItems = document.getElementById('cartTotalItems');

                    if (totalItems) {
                        totalItems.textContent = data.cart.total_items;
                    }

                    // Reload if cart is empty
                    if (data.cart.total_items === 0) {
                        location.reload();
                    }

                } catch (error) {

                    console.error(error);
                    alert('Impossible de supprimer cet article.');

                }

            });

        });
    </script>

@endsection
