@extends('layouts.admin')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <a
                href="{{ route('admin.orders.index') }}"
                class="text-decoration-none"
            >
                <i class="bi bi-arrow-left me-1"></i>
                Retour aux commandes
            </a>

            <h2 class="fw-bold mt-2 mb-0">
                Commande #{{ $order->id }}
            </h2>

        </div>

    </div>


    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif


    <div class="row g-4">


        {{-- CUSTOMER --}}

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <h5 class="fw-bold mb-4">
                        Informations client
                    </h5>


                    <div class="mb-3">

                        <small class="text-muted d-block">
                            Nom
                        </small>

                        <strong>
                            {{ $order->customer_name }}
                        </strong>

                    </div>


                    <div class="mb-3">

                        <small class="text-muted d-block">
                            Téléphone
                        </small>

                        <strong>
                            {{ $order->phone }}
                        </strong>

                    </div>


                    <div class="mb-3">

                        <small class="text-muted d-block">
                            Wilaya
                        </small>

                        <strong>
                            {{ $order->wilaya }}
                        </strong>

                    </div>


                    <div class="mb-3">

                        <small class="text-muted d-block">
                            Adresse
                        </small>

                        <div>
                            {{ $order->address }}
                        </div>

                    </div>


                    @if($order->note)

                        <div>

                            <small class="text-muted d-block">
                                Remarque
                            </small>

                            <div>
                                {{ $order->note }}
                            </div>

                        </div>

                    @endif

                </div>

            </div>


            {{-- STATUS --}}

            <div class="card border-0 shadow-sm mt-4">

                <div class="card-body">

                    <h5 class="fw-bold mb-3">
                        Statut
                    </h5>


                    <form
                        action="{{ route(
                            'admin.orders.updateStatus',
                            $order
                        ) }}"
                        method="POST"
                    >

                        @csrf
                        @method('PUT')


                        <select
                            name="status"
                            class="form-select mb-3"
                        >

                            <option
                                value="pending"
                                @selected($order->status === 'pending')
                            >
                                En attente
                            </option>

                            <option
                                value="confirmed"
                                @selected($order->status === 'confirmed')
                            >
                                Confirmée
                            </option>

                            <option
                                value="shipped"
                                @selected($order->status === 'shipped')
                            >
                                Expédiée
                            </option>

                            <option
                                value="delivered"
                                @selected($order->status === 'delivered')
                            >
                                Livrée
                            </option>

                            <option
                                value="cancelled"
                                @selected($order->status === 'cancelled')
                            >
                                Annulée
                            </option>

                        </select>


                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                        >
                            Mettre à jour
                        </button>

                    </form>

                </div>

            </div>

        </div>


        {{-- ORDER --}}

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <h5 class="fw-bold mb-4">
                        Articles commandés
                    </h5>


                    @foreach($order->items as $item)

                        <div
                            class="d-flex justify-content-between
                                   align-items-center
                                   py-3
                                   border-bottom"
                        >

                            <div>

                                <div class="fw-semibold">
                                    {{ $item->product_name }}
                                </div>


                                @if(
                                    $item->variant_name &&
                                    $item->variant_name !== 'DEFAULT'
                                )

                                    <small class="text-muted">
                                        {{ $item->variant_name }}
                                    </small>

                                @endif


                                <div class="small text-muted">

                                    {{ $item->quantity }}
                                    ×
                                    {{ number_format(
                                        $item->price,
                                        0,
                                        ',',
                                        ' '
                                    ) }}
                                    DA

                                </div>

                            </div>


                            <div class="fw-semibold">

                                {{ number_format(
                                    $item->total,
                                    0,
                                    ',',
                                    ' '
                                ) }}

                                DA

                            </div>

                        </div>

                    @endforeach


                    <div class="mt-4">

                        <div class="d-flex justify-content-between mb-2">

                            <span class="text-muted">
                                Sous-total
                            </span>

                            <span>
                                {{ number_format(
                                    $order->subtotal,
                                    0,
                                    ',',
                                    ' '
                                ) }}
                                DA
                            </span>

                        </div>


                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <span class="text-muted">
                                Livraison
                            </span>

                            <form
                                action="{{ route(
                                    'admin.orders.updateDeliveryFee',
                                    $order
                                ) }}"
                                method="POST"
                                class="d-flex gap-2"
                            >

                                @csrf
                                @method('PUT')

                        <div class="input-group" style="max-width: 180px;">

                            <input
                                type="number"
                                name="delivery_fee"
                                class="form-control"
                                value="{{ $order->delivery_fee }}"
                                min="0"
                                step="1"
                            >

                            <span class="input-group-text">
                                DA
                            </span>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-outline-primary"
                        >
                            <i class="bi bi-check-lg"></i>
                        </button>

                    </form>

                </div>


                        <hr>


                        <div class="d-flex justify-content-between">

                            <strong class="fs-5">
                                Total
                            </strong>

                            <strong
                                class="fs-4"
                                style="color: #a020f0;"
                            >
                                {{ number_format(
                                    $order->total,
                                    0,
                                    ',',
                                    ' '
                                ) }}
                                DA
                            </strong>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
