@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="card border-0 shadow-sm mb-4 text-white"
        style="background: linear-gradient(135deg,#a020f0,#00cfff);">

        <div class="card-body p-5">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h2 class="fw-bold mb-2">
                        Tableau de bord
                    </h2>

                    <p class="mb-0 opacity-75">
                        Bienvenue sur l'administration ErebusGear.
                    </p>

                </div>

                <div class="d-flex gap-2">

                    <a href="{{ route('products.create') }}"
                        class="btn btn-light">

                        <i class="bi bi-plus-circle me-2"></i>

                        Nouveau produit

                    </a>

                    <a href="{{ route('admin.orders.index') }}"
                        class="btn btn-outline-light">

                        <i class="bi bi-cart me-2"></i>

                        Commandes

                    </a>

                </div>

            </div>

        </div>

    </div>

    {{-- Statistics --}}
    <div class="row g-4 mb-5">

        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted">
                                Commandes en attente
                            </small>

                            <h2 class="fw-bold mt-2 mb-0">

                                {{ $pendingOrders }}

                            </h2>

                        </div>

                        <div class="rounded-circle bg-warning bg-opacity-25 p-3">

                            <i class="bi bi-clock-history fs-3 text-warning"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted">
                                Commandes confirmées
                            </small>

                            <h2 class="fw-bold mt-2 mb-0">

                                {{ $confirmedOrders }}

                            </h2>

                        </div>

                        <div class="rounded-circle bg-success bg-opacity-25 p-3">

                            <i class="bi bi-check-circle fs-3 text-success"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted">
                                Chiffre d'affaires
                            </small>

                            <h2 class="fw-bold mt-2 mb-0">

                                {{ number_format($totalRevenue,0,',',' ') }} DA

                            </h2>

                        </div>

                        <div class="rounded-circle bg-primary bg-opacity-25 p-3">

                            <i class="bi bi-cash-stack fs-3 text-primary"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted">
                                Produits
                            </small>

                            <h2 class="fw-bold mt-2 mb-0">

                                {{ $productsCount }}

                            </h2>

                        </div>

                        <div class="rounded-circle bg-info bg-opacity-25 p-3">

                            <i class="bi bi-box-seam fs-3 text-info"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row g-4">

        {{-- Recent Orders --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between">

                    <h5 class="fw-bold mb-0">
                        Dernières commandes
                    </h5>

                    <a href="{{ route('admin.orders.index') }}"
                        class="text-decoration-none">

                        Voir tout

                    </a>

                </div>

                <div class="table-responsive">

                    <table class="table align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th>Client</th>
                                <th>Wilaya</th>
                                <th>Total</th>
                                <th>Statut</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($recentOrders as $order)

                                <tr>

                                    <td>

                                        <div class="d-flex align-items-center">

                                            <div class="rounded-circle bg-primary text-white fw-bold me-3 d-flex align-items-center justify-content-center"
                                                style="width:45px;height:45px;">

                                                {{ strtoupper(substr($order->customer_name,0,1)) }}

                                            </div>

                                            <div>

                                                <div class="fw-semibold">

                                                    {{ $order->customer_name }}

                                                </div>

                                                <small class="text-muted">

                                                    #{{ $order->id }}

                                                </small>

                                            </div>

                                        </div>

                                    </td>

                                    <td>

                                        {{ $order->wilaya }}

                                    </td>

                                    <td>

                                        {{ number_format($order->total,0,',',' ') }} DA

                                    </td>

                                    <td>

                                        @switch($order->status)

                                            @case('pending')

                                                <span class="badge bg-warning text-dark">
                                                    En attente
                                                </span>

                                            @break

                                            @case('confirmed')

                                                <span class="badge bg-success">
                                                    Confirmée
                                                </span>

                                            @break

                                            @case('cancelled')

                                                <span class="badge bg-danger">
                                                    Annulée
                                                </span>

                                            @break

                                            @default

                                                <span class="badge bg-secondary">

                                                    {{ ucfirst($order->status) }}

                                                </span>

                                        @endswitch

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4"
                                        class="text-center py-5">

                                        <i class="bi bi-cart-x fs-1 text-muted"></i>

                                        <p class="mt-3 mb-0 text-muted">

                                            Aucune commande trouvée.

                                        </p>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        {{-- Out Of Stock --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white border-0 py-3">

                    <h5 class="fw-bold mb-0">

                        Produits en rupture

                    </h5>

                </div>

                <div class="list-group list-group-flush">

                    @forelse($outOfStockProducts as $product)

                        <div class="list-group-item">

                            <div class="d-flex justify-content-between align-items-center">

                                <div>

                                    <div class="fw-semibold">

                                        {{ $product->name }}

                                    </div>

                                    <small class="text-danger">

                                        Stock : 0

                                    </small>

                                </div>

                                <a href="{{ route('products.edit',$product) }}"
                                    class="btn btn-sm btn-outline-primary">

                                    Modifier

                                </a>

                            </div>

                        </div>

                    @empty

                        <div class="text-center py-5">

                            <i class="bi bi-check-circle-fill text-success fs-1"></i>

                            <p class="mt-3 mb-0">

                                Aucun produit en rupture.

                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
