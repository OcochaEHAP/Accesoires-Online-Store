@extends('layouts.app')

@section('title', 'Commande confirmée')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body text-center p-5">

                    {{-- SUCCESS ICON --}}
                    <div
                        class="mx-auto mb-4 d-flex align-items-center justify-content-center rounded-circle"
                        style="
                            width: 90px;
                            height: 90px;
                            background: rgba(160, 32, 240, 0.1);
                        "
                    >
                        <i
                            class="bi bi-check-lg"
                            style="
                                font-size: 3rem;
                                color: #a020f0;
                            "
                        ></i>
                    </div>


                    <p
                        class="text-uppercase fw-semibold mb-2"
                        style="color: #a020f0;"
                    >
                        ErebusGear
                    </p>


                    <h1 class="fw-bold mb-3">
                        Commande confirmée !
                    </h1>


                    <p class="text-secondary fs-5 mb-4">
                        Merci pour votre confiance.
                        Votre commande a bien été enregistrée.
                    </p>


                    {{-- ORDER NUMBER --}}
 


                    {{-- CUSTOMER INFO --}}
                    <div class="text-start mb-4">

                        <h5 class="fw-bold mb-3">
                            Informations de livraison
                        </h5>

                        <div class="row g-3">

                            <div class="col-md-6">

                                <small class="text-secondary d-block">
                                    Nom
                                </small>

                                <span class="fw-semibold">
                                    {{ $order->customer_name }}
                                </span>

                            </div>


                            <div class="col-md-6">

                                <small class="text-secondary d-block">
                                    Téléphone
                                </small>

                                <span class="fw-semibold">
                                    {{ $order->phone }}
                                </span>

                            </div>


                            <div class="col-md-6">

                                <small class="text-secondary d-block">
                                    Wilaya
                                </small>

                                <span class="fw-semibold">
                                    {{ $order->wilaya }}
                                </span>

                            </div>


                            <div class="col-md-6">

                                <small class="text-secondary d-block">
                                    Adresse
                                </small>

                                <span class="fw-semibold">
                                    {{ $order->address }}
                                </span>

                            </div>

                        </div>

                    </div>


                    <hr>


                    {{-- ORDER ITEMS --}}
                    <div class="text-start mt-4">

                        <h5 class="fw-bold mb-3">
                            Votre commande
                        </h5>


                        @foreach($order->items as $item)

                            <div
                                class="d-flex justify-content-between
                                       align-items-center py-3
                                       border-bottom"
                            >

                                <div>

                                    <div class="fw-semibold">
                                        {{ $item->product_name }}
                                    </div>

                                    @if($item->variant_name && $item->variant_name !== 'DEFAULT')

                                        <small class="text-secondary">
                                            {{ $item->variant_name }}
                                        </small>

                                    @endif

                                    <div class="small text-secondary">
                                        Quantité : {{ $item->quantity }}
                                    </div>

                                </div>


                                <div class="fw-semibold">

                                    {{ number_format($item->total, 0, ',', ' ') }}
                                    DA

                                </div>

                            </div>

                        @endforeach

                    </div>


                    {{-- TOTAL --}}
                    <div class="text-start mt-4">

                        <div class="d-flex justify-content-between mb-2">

                            <span class="text-secondary">
                                Sous-total
                            </span>

                            <span>
                                {{ number_format($order->subtotal, 0, ',', ' ') }}
                                DA
                            </span>

                        </div>

{{--
                        <div class="d-flex justify-content-between mb-3">

                            <span class="text-secondary">
                                Livraison
                            </span>

                            <span>
                                {{ $order->delivery_fee > 0
                                    ? number_format($order->delivery_fee, 0, ',', ' ') . ' DA'
                                    : 'Gratuit'
                                }}
                            </span>

                        </div> --}}


                        <hr>


                        <div class="d-flex justify-content-between">

                            <span class="fw-bold fs-5">
                                Total
                            </span>

                            <span
                                class="fw-bold fs-4"
                                style="color: #a020f0;"
                            >
                                {{ number_format($order->total, 0, ',', ' ') }}
                                DA
                            </span>

                        </div>

                    </div>


                    {{-- PAYMENT --}}
                    <div
                        class="alert mt-4 text-start"
                        style="
                            background: rgba(160, 32, 240, 0.08);
                            border: 1px solid rgba(160, 32, 240, 0.2);
                        "
                    >

                        <i
                            class="bi bi-cash-stack me-2"
                            style="color: #a020f0;"
                        ></i>

                        <strong>
                            les Frais de livraison
                        </strong>

                        <br>

                        <small class="text-secondary">
                            Nous vous confirmerons
                            les frais de livraison
                            par téléphone.
                        </small>

                    </div>





                      <div
                        class="alert mt-4 text-start"
                        style="
                            background: rgba(160, 32, 240, 0.08);
                            border: 1px solid rgba(160, 32, 240, 0.2);
                        "
                    >

                        <i
                            class="bi bi-cash-stack me-2"
                            style="color: #a020f0;"
                        ></i>

                        <strong>
                            Paiement à la livraison
                        </strong>

                        <br>

                        <small class="text-secondary">
                            Vous paierez le montant total lors de la réception
                            de votre commande.
                        </small>

                    </div>


                    {{-- ACTIONS --}}
                    <div class="d-flex flex-column flex-sm-row
                                justify-content-center gap-2 mt-4">

                        <a
                            href="{{ route('products.store.index') }}"
                            class="btn btn-primary px-4 py-2"
                        >
                            Continuer mes achats
                        </a>

                        <a
                            href="/"
                            class="btn btn-outline-secondary px-4 py-2"
                        >
                            Retour à l'accueil
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
