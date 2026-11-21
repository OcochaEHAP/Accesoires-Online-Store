@extends('layouts.app')

@section('title', 'Nos produits')

@section('content')

    <section class="py-5">

        <div class="container py-5">


            <form method="GET" action="{{ route('products.store.index') }}" class="mb-5">

                <div class="input-group">

                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="search" name="search" class="form-control border-start-0"
                        placeholder="Rechercher un produit..." value="{{ request('search') }}">

                    <button class="btn btn-primary px-4">
                        Rechercher
                    </button>

                </div>

            </form>



            <!-- Header -->

            <div class="text-center mb-5">

                <p class="text-uppercase fw-semibold mb-2"
                    style="
                    color: #a855f7;
                    text-shadow: 0 0 15px #a855f7;
                ">
                    Notre sélection
                </p>

                <h1 class="display-5 fw-bold">
                    Nos <span class="text-primary">produits</span>
                </h1>

                <p class="text-secondary mx-auto" style="max-width: 650px;">
                    Découvrez notre sélection d'accessoires modernes
                    et technologiques.
                </p>

            </div>


            <!-- Products -->

            <div class="row g-4">

                @forelse($products as $product)
                    <div class="col-md-6 col-lg-4 col-xl-3">

                        <div class="card h-100 bg-black border-secondary rounded-4 overflow-hidden">


                            <!-- Image -->

                            @if ($product->images->isNotEmpty())
                             
                                <img src="{{ asset('storage/products/' . $product->images->first()->image) }}"
                                    class="card-img-top" alt="{{ $product->name }}"
                                    style="
                                    height: 250px;
                                    object-fit: cover;
                                ">
                            @else
                                <div class="d-flex align-items-center justify-content-center bg-dark"
                                    style="height: 250px;">

                                    <i class="bi bi-image fs-1 text-secondary"></i>

                                </div>
                            @endif


                            <!-- Content -->

                            <div class="card-body d-flex flex-column p-4">

                                <h5 class="card-title fw-bold">
                                    {{ $product->name }}
                                </h5>


                                <p class="card-text text-secondary small">

                                    {{ Str::limit($product->description, 80) }}

                                </p>


                                <!-- Price -->

                                @if ($product->variants->count() > 1)
                                    @php
                                        $minPrice = $product->variants->min('sell_price');
                                        $maxPrice = $product->variants->max('sell_price');
                                    @endphp

                                    <p class="fw-bold text-primary mb-3">

                                        {{ number_format($minPrice, 0, ',', ' ') }}
                                        DA

                                        -

                                        {{ number_format($maxPrice, 0, ',', ' ') }}
                                        DA

                                    </p>
                                @else
                                    <p class="fw-bold text-primary mb-3">

                                        {{ number_format($product->variants->first()->sell_price ?? 0, 0, ',', ' ') }}
                                        DA

                                    </p>
                                @endif


                                <!-- Button -->

                                <a href="{{ route('products.store.show', $product->slug) }}"
                                    class="btn btn-outline-primary mt-auto">

                                    Voir le produit

                                    <i class="bi bi-arrow-right ms-1"></i>

                                </a>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="text-center py-5">

                            <i class="bi bi-box-seam fs-1 text-secondary"></i>

                            <h4 class="mt-3">
                                Aucun produit disponible
                            </h4>

                            <p class="text-secondary">
                                Nos produits seront bientôt disponibles.
                            </p>

                        </div>

                    </div>
                @endforelse

            </div>

            @if ($products->hasPages())
                <nav class="mt-5 d-flex justify-content-center">

                    {{ $products->onEachSide(1)->links('vendor.pagination.store') }}

                </nav>
            @endif

        </div>

    </section>

@endsection
