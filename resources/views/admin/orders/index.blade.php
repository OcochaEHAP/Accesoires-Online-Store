@extends('layouts.admin')

@section('content')

<div class="container-fluid py-4">

  <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                Commandes
            </h2>

            <p class="text-muted mb-0">
                Gérez les commandes de vos clients.
            </p>
        </div>

        @if($pendingOrders > 0)

            <div class="badge bg-warning text-dark fs-6 px-3 py-2">
                <i class="bi bi-clock me-1"></i>

                {{ $pendingOrders }}
                {{ $pendingOrders > 1 ? 'commandes' : 'commande' }}
                en attente
            </div>

        @endif

    </div>


    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

        <form method="GET" class="row g-3 mb-4">

    <div class="col-md-5">

        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Commande, client ou téléphone..."
            value="{{ request('search') }}"
        >

    </div>

    <div class="col-md-3">

        <select
            name="status"
            class="form-select"
        >

            <option value="">
                Tous les statuts
            </option>

            <option value="pending"
                @selected(request('status') == 'pending')>
                En attente
            </option>

            <option value="confirmed"
                @selected(request('status') == 'confirmed')>
                Confirmée
            </option>

            <option value="shipped"
                @selected(request('status') == 'shipped')>
                Expédiée
            </option>

            <option value="delivered"
                @selected(request('status') == 'delivered')>
                Livrée
            </option>

            <option value="cancelled"
                @selected(request('status') == 'cancelled')>
                Annulée
            </option>

        </select>

    </div>

        <div class="col-md-2">

            <select
                name="sort"
                class="form-select"
            >

                <option value="latest"
                    @selected(request('sort') != 'oldest')>
                    Plus récentes
                </option>

                <option value="oldest"
                    @selected(request('sort') == 'oldest')>
                    Plus anciennes
                </option>

            </select>

        </div>

        <div class="col-md-2 d-grid">

            <button
                class="btn btn-primary"
            >
                <i class="bi bi-search"></i>

                Rechercher
            </button>


        </div>

    </form>
    <div class="card border-0 shadow-sm">

        <div class="card-body p-0">


            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th>
                                Commande
                            </th>

                            <th>
                                Client
                            </th>

                            <th>
                                Wilaya
                            </th>

                            <th>
                                Total
                            </th>

                            <th>
                                Statut
                            </th>

                            <th>
                                Date
                            </th>

                            <th class="text-end">
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($orders as $order)

                            <tr>

                                <td>
                                    <strong>
                                        #{{ $order->id }}
                                    </strong>
                                </td>


                                <td>

                                    <div class="fw-semibold">
                                        {{ $order->customer_name }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $order->phone }}
                                    </small>

                                </td>


                                <td>
                                    {{ $order->wilaya }}
                                </td>


                                <td class="fw-semibold">

                                    {{ number_format(
                                        $order->total,
                                        0,
                                        ',',
                                        ' '
                                    ) }}

                                    DA

                                </td>


                                <td>

                                    @php

                                        $statusClass = match($order->status) {

                                            'pending' =>
                                                'bg-warning text-dark',

                                            'confirmed' =>
                                                'bg-primary',

                                            'shipped' =>
                                                'bg-info text-dark',

                                            'delivered' =>
                                                'bg-success',

                                            'cancelled' =>
                                                'bg-danger',

                                            default =>
                                                'bg-secondary',

                                        };

                                    @endphp


                                    <span class="badge {{ $statusClass }}">

                                        {{ match($order->status) {

                                            'pending' => 'En attente',
                                            'confirmed' => 'Confirmée',
                                            'shipped' => 'Expédiée',
                                            'delivered' => 'Livrée',
                                            'cancelled' => 'Annulée',

                                            default => $order->status,

                                        } }}

                                    </span>

                                </td>


                                <td>

                                    <small>

                                        {{ $order->created_at->format('d/m/Y H:i') }}

                                    </small>

                                </td>


                                <td class="text-end">

                                    <a
                                        href="{{ route('admin.orders.show', $order) }}"
                                        class="btn btn-sm
                                            {{ $order->status === 'pending'
                                                ? 'btn-warning'
                                                : 'btn-outline-primary' }}"
                                    >
                                        <i class="bi bi-eye me-1"></i>

                                        {{ $order->status === 'pending'
                                            ? 'Traiter'
                                            : 'Voir'
                                        }}
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="7"
                                    class="text-center py-5"
                                >

                                    <i
                                        class="bi bi-inbox fs-1 text-muted"
                                    ></i>

                                    <p class="text-muted mt-3 mb-0">
                                        Aucune commande pour le moment.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>



                </table>


<div class="card-footer bg-white border-0">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">

        <small class="text-muted mb-3 mb-md-0 hidden">
            Affichage de
            <strong>{{ $orders->firstItem() }}</strong>
            à
            <strong>{{ $orders->lastItem() }}</strong>
            sur
            <strong>{{ $orders->total() }}</strong>
            commandes
        </small>

        {{ $orders->links('pagination::bootstrap-5') }}

    </div>

</div>
            </div>

        </div>

    </div>

</div>

@endsection
