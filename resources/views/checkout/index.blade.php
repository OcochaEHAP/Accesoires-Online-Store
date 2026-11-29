@extends('layouts.app')

@section('title', 'Passer la commande')

@section('content')

    <div class="container py-5">

        {{-- Header --}}
        <div class="mb-5">
            <p class="text-uppercase fw-semibold mb-2" style="color: #a855f7; letter-spacing: 2px;">
                EREBUSGEAR
            </p>

            <h1 class="fw-bold text-white">
                Finaliser votre <span style="color: #a855f7;">commande.</span>
            </h1>

            <p class="text-secondary mb-0">
                Encore quelques informations pour recevoir votre commande.
            </p>
        </div>

        {{-- Error --}}
        @if (session('error'))
            <div class="alert alert-danger rounded-3">
                {{ session('error') }}
            </div>
        @endif

        <div class="row g-4">

            {{-- CUSTOMER INFORMATION --}}
            <div class="col-lg-7">

                <div class="card bg-black border-secondary rounded-4">
                    <div class="card-body p-4 p-md-5">

                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="d-flex align-items-center justify-content-center rounded-3"
                                style="width: 45px; height: 45px; background: rgba(168,85,247,.12); color: #a855f7;">
                                <i class="bi bi-truck fs-4"></i>
                            </div>

                            <div>
                                <h4 class="fw-bold text-white mb-1">
                                    Informations de livraison
                                </h4>
                                <p class="text-secondary small mb-0">
                                    Où devons-nous livrer votre commande ?
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('checkout.store') }}" method="POST">
                            @csrf

                            {{-- NAME --}}
                            <div class="mb-4">
                                <label for="customer_name" class="form-label text-white fw-semibold">
                                    Nom complet
                                </label>

                                <input type="text" name="customer_name" id="customer_name"
                                    class="form-control form-control-lg bg-dark text-white border-secondary @error('customer_name') is-invalid @enderror"
                                    value="{{ old('customer_name') }}" placeholder="Votre nom complet" required>

                                @error('customer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- PHONE --}}
                            <div class="mb-4">
                                <label for="phone" class="form-label text-white fw-semibold">
                                    Numéro de téléphone
                                </label>

                                <input type="tel" name="phone" id="phone"
                                    class="form-control form-control-lg bg-dark text-white border-secondary @error('phone') is-invalid @enderror"
                                    value="{{ old('phone') }}" placeholder="05 XX XX XX XX" required>

                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- WILAYA --}}
                            <div class="mb-4">
                                <label for="wilaya" class="form-label text-white fw-semibold">
                                    Wilaya
                                </label>

                                <input type="text" name="wilaya" id="wilaya"
                                    class="form-control form-control-lg bg-dark text-white border-secondary @error('wilaya') is-invalid @enderror"
                                    value="{{ old('wilaya') }}" placeholder="Votre Wilaya" required>

                                @error('wilaya')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- ADDRESS --}}
                            <div class="mb-4">
                                <label for="address" class="form-label text-white fw-semibold">
                                    Adresse de livraison
                                </label>

                                <textarea name="address" id="address" rows="3"
                                    class="form-control bg-dark text-white border-secondary @error('address') is-invalid @enderror"
                                    placeholder="Commune, quartier, rue, numéro..." required>{{ old('address') }}</textarea>

                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- NOTE --}}
                            <div class="mb-4">
                                <label for="note" class="form-label text-white fw-semibold">
                                    Remarque
                                    <span class="text-secondary fw-normal">(optionnel)</span>
                                </label>

                                <textarea name="note" id="note" rows="3" class="form-control bg-dark text-white border-secondary"
                                    placeholder="Une remarque concernant votre commande...">{{ old('note') }}</textarea>
                            </div>

                            {{-- PAYMENT --}}
                            <div class="rounded-4 p-3 mb-4" style="background: #15121c; border: 1px solid #393044;">

                                <div class="d-flex align-items-center gap-3">
                                    <div class="d-flex align-items-center justify-content-center rounded-3"
                                        style="width: 45px; height: 45px; background: rgba(168,85,247,.12); color: #a855f7;">
                                        <i class="bi bi-cash-stack fs-4"></i>
                                    </div>

                                    <div>
                                        <div class="fw-bold text-white">
                                            Paiement à la livraison
                                        </div>

                                        <small class="text-secondary">
                                            Payez uniquement lors de la réception de votre commande.
                                        </small>
                                    </div>

                                    <div class="ms-auto">
                                        <i class="bi bi-check-circle-fill fs-4" style="color: #a855f7;"></i>
                                    </div>
                                </div>
                            </div>

                            {{-- SUBMIT --}}
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-3 fw-semibold rounded-3">
                                <i class="bi bi-check-circle me-2"></i>
                                Confirmer ma commande
                            </button>

                            <p class="text-secondary text-center small mt-3 mb-0">
                                En confirmant, vous validez votre commande.
                            </p>

                        </form>
                    </div>
                </div>
            </div>

            {{-- ORDER SUMMARY --}}
            <div class="col-lg-5">

                <div class="card bg-black border-secondary rounded-4 sticky-lg-top" style="top: 100px;">

                    <div class="card-body p-4">

                        <h4 class="fw-bold text-white mb-1">
                            Votre commande
                        </h4>

                        <p class="text-secondary small mb-4">
                            {{ $cart->total_items }} article(s) dans votre panier
                        </p>

                        {{-- ITEMS --}}
                        @foreach ($cart->items as $item)

                            @php
                                $product = $item->product;
                                $image = $product?->images->first();
                            @endphp

                            @if ($product)
                                <div class="d-flex gap-3 mb-4">

                                    {{-- IMAGE --}}
                                    @if ($image)
                                        <img src="{{ asset('storage/products/' . $image->image) }}"
                                            alt="{{ $product->name }}" class="rounded-3"
                                            style="width: 75px; height: 75px; object-fit: cover;">
                                    @else
                                        <div class="rounded-3 bg-dark d-flex align-items-center justify-content-center"
                                            style="width: 75px; height: 75px; flex-shrink: 0;">
                                            <i class="bi bi-image text-secondary fs-4"></i>
                                        </div>
                                    @endif

                                    {{-- DETAILS --}}
                                    <div class="flex-grow-1">

                                        <div class="fw-semibold text-white">
                                            {{ $product->name }}
                                        </div>

                                        {{-- SELECTED OPTIONS --}}
                                        @if (!empty($item->selected_options))
                                            <div class="mt-1">
                                                @foreach ($item->selected_options as $optionName => $optionValue)
                                                    <div class="small text-secondary">
                                                        {{ $optionName }} :
                                                        <span class="text-white">
                                                            {{ $optionValue }}
                                                        </span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif

                                        <div class="small text-secondary mt-1">
                                            Quantité : {{ $item->quantity }}
                                        </div>

                                    </div>

                                    {{-- PRICE --}}
                                    <div class="text-end">
                                        <div class="fw-semibold text-white">
                                            {{ number_format($item->line_total, 0, ',', ' ') }}
                                            <small>DA</small>
                                        </div>
                                    </div>

                                </div>
                            @endif

                        @endforeach

                        <hr class="border-secondary">

                        {{-- SUBTOTAL --}}
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">Sous-total</span>

                            <span class="text-white">
                                {{ number_format($cart->subtotal, 0, ',', ' ') }} DA
                            </span>
                        </div>

                        {{-- DELIVERY --}}
                        <div class="d-flex justify-content-between gap-3 mb-3">
                            <span class="text-secondary">Livraison</span>

                            <span class="text-white text-end small">
                                À confirmer par téléphone
                            </span>
                        </div>

                        <hr class="border-secondary">

                        {{-- TOTAL --}}
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <div class="fw-bold text-white fs-5">
                                    Total
                                </div>
                                <small class="text-secondary">
                                    Hors frais de livraison
                                </small>
                            </div>

                            <div class="fw-bold fs-4" style="color: #a855f7;">
                                {{ number_format($cart->subtotal, 0, ',', ' ') }} DA
                            </div>
                        </div>

                        {{-- TRUST --}}
                        <div class="mt-4 p-3 rounded-3" style="background: #15121c;">

                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-shield-check" style="color: #a855f7;"></i>
                                <small class="text-white fw-semibold">
                                    Commande sécurisée
                                </small>
                            </div>

                            <small class="text-secondary">
                                Vos informations sont utilisées uniquement pour traiter et livrer votre commande.
                            </small>
                        </div>

                    </div>
                </div>

                <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary w-100 mt-3 py-3 rounded-3">
                    <i class="bi bi-arrow-left me-2"></i>
                    Retour au panier
                </a>

            </div>
        </div>
    </div>

@endsection
