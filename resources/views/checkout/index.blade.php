@extends('layouts.app')

@section('title', 'Passer la commande')

@section('content')

<div class="container py-5">

    <div class="mb-5">
        <p class="text-uppercase fw-semibold mb-2"
           style="color: #a020f0;">
            ErebusGear
        </p>

        <h1 class="fw-bold">
            Passer la commande
        </h1>

        <p class="text-secondary mb-0">
            Remplissez vos informations pour confirmer votre commande.
        </p>
    </div>


    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif


    <div class="row g-4">

        {{-- ========================= --}}
        {{-- CUSTOMER INFORMATION --}}
        {{-- ========================= --}}

        <div class="col-lg-7">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4">

                    <h4 class="fw-bold mb-4">
                        Informations de livraison
                    </h4>


                    <form
                        action="{{ route('checkout.store') }}"
                        method="POST"
                    >

                        @csrf


                        {{-- NAME --}}
                        <div class="mb-3">

                            <label
                                for="customer_name"
                                class="form-label fw-semibold"
                            >
                                Nom complet
                            </label>

                            <input
                                type="text"
                                name="customer_name"
                                id="customer_name"
                                class="form-control form-control-lg @error('customer_name') is-invalid @enderror"
                                value="{{ old('customer_name') }}"
                                placeholder="Votre nom complet"
                                required
                            >

                            @error('customer_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- PHONE --}}
                        <div class="mb-3">

                            <label
                                for="phone"
                                class="form-label fw-semibold"
                            >
                                Numéro de téléphone
                            </label>

                            <input
                                type="tel"
                                name="phone"
                                id="phone"
                                class="form-control form-control-lg @error('phone') is-invalid @enderror"
                                value="{{ old('phone') }}"
                                placeholder="05 XX XX XX XX"
                                required
                            >

                            @error('phone')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- WILAYA --}}
                        <div class="mb-3">

                            <label
                                for="wilaya"
                                class="form-label fw-semibold"
                            >
                                Wilaya
                            </label>

                            <input
                                type="text"
                                name="wilaya"
                                id="wilaya"
                                class="form-control form-control-lg @error('wilaya') is-invalid @enderror"
                                value="{{ old('wilaya') }}"
                                placeholder="Votre Wilaya "
                                required
                            >





                            @error('wilaya')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- ADDRESS --}}
                        <div class="mb-3">

                            <label
                                for="address"
                                class="form-label fw-semibold"
                            >
                                Adresse de livraison
                            </label>

                            <textarea
                                name="address"
                                id="address"
                                rows="3"
                                class="form-control @error('address') is-invalid @enderror"
                                placeholder="Adresse complète..."
                                required
                            >{{ old('address') }}</textarea>

                            @error('address')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- NOTE --}}
                        <div class="mb-4">

                            <label
                                for="note"
                                class="form-label fw-semibold"
                            >
                                Remarque
                                <span class="text-secondary fw-normal">
                                    (optionnel)
                                </span>
                            </label>

                            <textarea
                                name="note"
                                id="note"
                                rows="3"
                                class="form-control"
                                placeholder="Une remarque concernant votre commande..."
                            >{{ old('note') }}</textarea>

                        </div>


                        {{-- PAYMENT --}}
                        <div class="border rounded-3 p-3 mb-4">

                            <div class="d-flex align-items-center">

                                <i
                                    class="bi bi-cash-stack fs-3 me-3"
                                    style="color: #a020f0;"
                                ></i>

                                <div>

                                    <div class="fw-bold">
                                        Paiement à la livraison
                                    </div>

                                    <small class="text-secondary">
                                        Vous payez lors de la réception de votre commande.
                                    </small>

                                </div>

                            </div>

                        </div>


                        <button
                            type="submit"
                            class="btn btn-primary btn-lg w-100 py-3"
                        >
                            <i class="bi bi-check-circle me-2"></i>
                            Confirmer la commande
                        </button>

                    </form>

                </div>

            </div>

        </div>


        {{-- ========================= --}}
        {{-- ORDER SUMMARY --}}
        {{-- ========================= --}}

        <div class="col-lg-5">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4">

                    <h4 class="fw-bold mb-4">
                        Votre commande
                    </h4>


                    @foreach($cart->items as $item)

                        <div class="d-flex align-items-center mb-3">

                            @php
                                $product = $item->variant->product;
                                $image = $product->images->first();
                            @endphp


                            @if($image)

                                <img
                                    src="{{ asset('storage/products/' . $image->image) }}"
                                    alt="{{ $product->name }}"
                                    class="rounded-3 me-3"
                                    style="
                                        width: 70px;
                                        height: 70px;
                                        object-fit: cover;
                                    "
                                >

                            @else

                                <div
                                    class="bg-light rounded-3 me-3 d-flex
                                           align-items-center
                                           justify-content-center"
                                    style="
                                        width: 70px;
                                        height: 70px;
                                    "
                                >
                                    <i class="bi bi-image text-secondary"></i>
                                </div>

                            @endif


                            <div class="flex-grow-1">

                                <div class="fw-semibold">
                                    {{ $product->name }}
                                </div>

                                @if($item->variant->name !== 'DEFAULT')

                                    <small class="text-secondary">
                                        {{ $item->variant->name }}
                                    </small>

                                @endif

                                <div class="small text-secondary">
                                    Quantité : {{ $item->quantity }}
                                </div>

                            </div>


                            <div class="fw-semibold">

                                {{ number_format($item->line_total, 0, ',', ' ') }}
                                DA

                            </div>

                        </div>

                    @endforeach


                    <hr class="my-4">


                    <div class="d-flex justify-content-between mb-2">

                        <span class="text-secondary">
                            Sous-total
                        </span>

                        <span>
                            {{ number_format($cart->subtotal, 0, ',', ' ') }}
                            DA
                        </span>

                    </div>


                    <div class="d-flex justify-content-between mb-3">

                        <span class="text-secondary">
                            Livraison
                        </span>

                        <span>
                            Nous vous confirmerons
                           <br> les frais de livraison
                           <br> par téléphone.
                        </span>

                    </div>


                    <hr>


                    <div class="d-flex justify-content-between align-items-center mt-3">

                        <span class="fw-bold">
                            Total
                        </span>

                        <span
                            class="fw-bold fs-4"
                            style="color: #a020f0;"
                        >
                            {{ number_format($cart->subtotal, 0, ',', ' ') }}
                            DA
                        </span>

                    </div>

                </div>

            </div>


            <a
                href="{{ route('cart.index') }}"
                class="btn btn-outline-secondary w-100 mt-3"
            >
                <i class="bi bi-arrow-left me-2"></i>
                Retour au panier
            </a>

        </div>

    </div>

</div>

@endsection
