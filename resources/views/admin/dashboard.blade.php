
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="card border-0 shadow-sm mb-4 overflow-hidden"
         style="background: linear-gradient(120deg, #171126 0%, #352052 55%, #087f9b 100%); border-radius: 18px;">

        <div class="card-body p-4 p-lg-5 text-white">

            <div class="row align-items-center">

                <div class="col-lg-7">

                    <span class="badge rounded-pill mb-3 px-3 py-2"
                          style="background: rgba(255,255,255,.15);">
                        EREBUSGEAR ADMIN
                    </span>

                    <h2 class="fw-bold mb-2">
                        Tableau de bord
                    </h2>

                    <p class="mb-0 text-white-50">
                        Gérez votre boutique, suivez vos commandes
                        et consultez vos performances.
                    </p>

                </div>

                <div class="col-lg-5 mt-4 mt-lg-0">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">

                        <a href="{{ route('products.create') }}"
                           class="btn btn-light fw-semibold px-3">
                            <i class="bi bi-plus-lg me-2"></i>
                            Nouveau produit
                        </a>

                        <a href="{{ route('admin.orders.index') }}"
                           class="btn btn-outline-light px-3">
                            <i class="bi bi-cart3 me-2"></i>
                            Commandes
                        </a>

                    </div>
                </div>

            </div>

        </div>
    </div>


    {{-- STATISTICS --}}
    <div class="row g-3 mb-4">

        {{-- PENDING --}}
        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100"
                 style="border-radius: 14px;">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <small class="text-muted fw-semibold">
                                Commandes en attente
                            </small>

                            <h2 class="fw-bold mt-2 mb-0">
                                {{ $pendingOrders }}
                            </h2>
                        </div>

                        <div class="rounded-3 p-3"
                             style="background: #fff4db;">
                            <i class="bi bi-clock-history fs-4 text-warning"></i>
                        </div>

                    </div>

                    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
                       class="small text-decoration-none mt-3 d-inline-block">
                        Traiter les commandes
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>

                </div>
            </div>

        </div>


        {{-- CONFIRMED --}}
        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100"
                 style="border-radius: 14px;">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <small class="text-muted fw-semibold">
                                Commandes confirmées
                            </small>

                            <h2 class="fw-bold mt-2 mb-0">
                                {{ $confirmedOrders }}
                            </h2>
                        </div>

                        <div class="rounded-3 p-3"
                             style="background: #e4f8ed;">
                            <i class="bi bi-check-circle fs-4 text-success"></i>
                        </div>

                    </div>

                    <a href="{{ route('admin.orders.index', ['status' => 'confirmed']) }}"
                       class="small text-decoration-none mt-3 d-inline-block">
                        Voir les commandes
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>

                </div>
            </div>

        </div>


        {{-- REVENUE --}}
        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100"
                 style="border-radius: 14px;">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <small class="text-muted fw-semibold">
                                Chiffre d'affaires
                            </small>

                            <h2 class="fw-bold mt-2 mb-0">
                                {{ number_format($totalRevenue, 0, ',', ' ') }}
                                <small class="fs-6 text-muted">DA</small>
                            </h2>
                        </div>

                        <div class="rounded-3 p-3"
                             style="background: #f0e8ff;">
                            <i class="bi bi-cash-stack fs-4"
                               style="color: #8b45d1;"></i>
                        </div>

                    </div>

                    <small class="text-muted mt-3 d-block">
                        Selon les données calculées par le dashboard
                    </small>

                </div>
            </div>

        </div>


        {{-- PRODUCTS --}}
        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100"
                 style="border-radius: 14px;">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <small class="text-muted fw-semibold">
                                Produits
                            </small>

                            <h2 class="fw-bold mt-2 mb-0">
                                {{ $productsCount }}
                            </h2>
                        </div>

                        <div class="rounded-3 p-3"
                             style="background: #e3f7fc;">
                            <i class="bi bi-box-seam fs-4 text-info"></i>
                        </div>

                    </div>

                    <a href="{{ route('products.index') }}"
                       class="small text-decoration-none mt-3 d-inline-block">
                        Gérer les produits
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>

                </div>
            </div>

        </div>

    </div>


    <div class="row g-4">

        {{-- RECENT ORDERS --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm h-100"
                 style="border-radius: 14px;">

                <div class="card-header bg-white border-0 p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <h5 class="fw-bold mb-1">
                                Dernières commandes
                            </h5>

                            <small class="text-muted">
                                Activité récente de votre boutique
                            </small>
                        </div>

                        <a href="{{ route('admin.orders.index') }}"
                           class="btn btn-sm btn-outline-primary">
                            Voir tout
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    </div>

                </div>


                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Client</th>
                                <th>Wilaya</th>
                                <th>Total</th>
                                <th>Statut</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($recentOrders as $order)

                                @php
                                    $statusClass = match($order->status) {
                                        'pending' => 'bg-warning text-dark',
                                        'confirmed' => 'bg-success',
                                        'shipped' => 'bg-info text-dark',
                                        'delivered' => 'bg-primary',
                                        'cancelled' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };

                                    $statusLabel = match($order->status) {
                                        'pending' => 'En attente',
                                        'confirmed' => 'Confirmée',
                                        'shipped' => 'Expédiée',
                                        'delivered' => 'Livrée',
                                        'cancelled' => 'Annulée',
                                        default => $order->status,
                                    };
                                @endphp

                                <tr>

                                    <td class="ps-4">

                                        <div class="d-flex align-items-center">

                                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold me-3"
                                                 style="width: 40px; height: 40px; background: #f0e8ff; color: #8b45d1;">
                                                {{ strtoupper(substr($order->customer_name, 0, 1)) }}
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

                                    <td class="fw-semibold text-nowrap">
                                        {{ number_format($order->total, 0, ',', ' ') }}
                                        DA
                                    </td>

                                    <td>
                                        <span class="badge {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    <td class="text-end pe-3">

                                        <a href="{{ route('admin.orders.show', $order) }}"
                                           class="btn btn-sm btn-light border"
                                           title="Voir la commande">
                                            <i class="bi bi-arrow-up-right"></i>
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="text-center py-5">

                                        <i class="bi bi-inbox fs-1 text-muted"></i>

                                        <p class="text-muted mt-3 mb-0">
                                            Aucune commande pour le moment.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        {{-- QUICK ACCESS --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm mb-4"
                 style="border-radius: 14px;">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-1">
                        Accès rapide
                    </h5>

                    <p class="text-muted small mb-4">
                        Les outils essentiels de votre boutique
                    </p>

                    <div class="d-grid gap-3">

                        <a href="{{ route('products.create') }}"
                           class="d-flex align-items-center text-decoration-none p-3 rounded-3"
                           style="background: #f7f2ff; color: #7135b5;">

                            <i class="bi bi-plus-circle fs-4 me-3"></i>

                            <div>
                                <div class="fw-semibold">
                                    Ajouter un produit
                                </div>
                                <small class="text-muted">
                                    Créer une nouvelle fiche produit
                                </small>
                            </div>

                            <i class="bi bi-chevron-right ms-auto"></i>

                        </a>


                        <a href="{{ route('products.index') }}"
                           class="d-flex align-items-center text-decoration-none p-3 rounded-3"
                           style="background: #eefaff; color: #087f9b;">

                            <i class="bi bi-box-seam fs-4 me-3"></i>

                            <div>
                                <div class="fw-semibold">
                                    Catalogue produits
                                </div>
                                <small class="text-muted">
                                    Modifier vos produits
                                </small>
                            </div>

                            <i class="bi bi-chevron-right ms-auto"></i>

                        </a>


                        <a href="{{ route('admin.orders.index') }}"
                           class="d-flex align-items-center text-decoration-none p-3 rounded-3"
                           style="background: #effaf3; color: #198754;">

                            <i class="bi bi-receipt fs-4 me-3"></i>

                            <div>
                                <div class="fw-semibold">
                                    Toutes les commandes
                                </div>
                                <small class="text-muted">
                                    Consulter et gérer les ventes
                                </small>
                            </div>

                            <i class="bi bi-chevron-right ms-auto"></i>

                        </a>

                    </div>

                </div>
            </div>


            {{-- STORE SUMMARY --}}
            <div class="card border-0 shadow-sm"
                 style="border-radius: 14px;">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">
                        Résumé de la boutique
                    </h5>

                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted">Produits au catalogue</span>
                        <strong>{{ $productsCount }}</strong>
                    </div>

                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted">Commandes en attente</span>
                        <strong class="text-warning">{{ $pendingOrders }}</strong>
                    </div>

                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted">Commandes confirmées</span>
                        <strong class="text-success">{{ $confirmedOrders }}</strong>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
