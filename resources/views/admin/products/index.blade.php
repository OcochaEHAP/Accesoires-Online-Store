@extends('layouts.admin')

@section('title', 'Products')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="mb-0">Products</h3>
            <small class="text-muted">
                {{ $products->count() }} products
            </small>
        </div>

        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i>
            Add Product
        </a>

    </div>



    <form method="GET" class="row g-3 mb-4">

    <div class="col-md-5">

        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Nom, SKU ou slug..."
            value="{{ request('search') }}"
        >

    </div>


    <div class="col-md-2">

    <select
        name="stock"
        class="form-select"
    >

        <option value="">
            Tous les stocks
        </option>

        <option
            value="available"
            @selected(request('stock') == 'available')
        >
            En stock
        </option>

        <option
            value="out"
            @selected(request('stock') == 'out')
        >
            Rupture de stock
        </option>

    </select>

</div>

    <div class="col-md-2">

        <select
            name="sort"
            class="form-select"
        >

            <option
                value="latest"
                @selected(request('sort') != 'oldest' && request('sort') != 'name')
            >
                Plus récents
            </option>

            <option
                value="oldest"
                @selected(request('sort') == 'oldest')
            >
                Plus anciens
            </option>

            <option
                value="name"
                @selected(request('sort') == 'name')
            >
                Nom A-Z
            </option>

        </select>

    </div>

    <div class="col-md-2 d-flex gap-2">

        <button
            class="btn btn-primary flex-grow-1"
        >
            <i class="bi bi-search"></i>
        </button>

        <a
            href="{{ route('products.index') }}"
            class="btn btn-outline-secondary"
        >
            <i class="bi bi-arrow-clockwise"></i>
        </a>

    </div>

</form>

    <div class="card shadow-sm">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th>Product</th>
                            <th>SKU</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                    @forelse($products as $product)

                        @php

                            $defaultVariant = $product->variants->first();

                        @endphp

                        <tr>

                            {{-- Product --}}
                            <td>

                                <div class="fw-semibold">
                                    {{ $product->name }}
                                </div>

                                {{-- <small class="text-muted">
                                    {{ $product->description }}
                                </small> --}}

                            </td>

                            {{-- SKU --}}
                            <td>

                                {{ $product->sku }}

                            </td>

                            {{-- Price --}}
                            <td>

                                @if($product->has_variants)

                                    {{ $product->variants->min('sell_price') }}

                                    @if($product->variants->min('sell_price') != $product->variants->max('sell_price'))

                                        -
                                        {{ $product->variants->max('sell_price') }}

                                    @endif

                                @else

                                    {{ $defaultVariant->sell_price }}

                                @endif

                            </td>

                            {{-- Stock --}}
                            <td>

                                @if($product->has_variants)

                                    {{ $product->variants->sum('stock') }}

                                @else

                                    {{ $defaultVariant->stock }}

                                @endif

                            </td>

                            {{-- Type --}}
                            <td>

                                @if($product->has_variants)

                                    <button
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#variantsModal{{ $product->id }}">

                                        {{ $product->variants->count() }} Variants

                                    </button>

                                @else

                                    <span class="badge bg-secondary">
                                        Simple
                                    </span>

                                @endif

                            </td>

                            {{-- Status --}}
                            <td>

                                @php
                                    $stock = $product->has_variants
                                        ? $product->variants->sum('stock')
                                        : $defaultVariant->stock;
                                @endphp

                                @if($stock > 0)

                                    <span class="badge bg-success">
                                        In Stock
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        Out of Stock
                                    </span>

                                @endif

                            </td>

                            {{-- Actions --}}
                            <td class="text-end">

                                <a
                                    href="{{ route('products.edit', $product) }}"
                                    class="btn btn-sm btn-warning">

                                    Edit

                                </a>

                                <form
                                    action="{{ route('products.destroy', $product) }}"
                                    method="POST"
                                    class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="btn btn-sm btn-danger"
                                        type="submit">

                                        Delete

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center py-5">

                                <h5 class="mb-1">
                                    No products found
                                </h5>

                                <p class="text-muted mb-3">
                                    Your catalog is empty.
                                </p>

                                <a
                                    href="{{ route('products.create') }}"
                                    class="btn btn-primary">

                                    Add your first product

                                </a>

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>



    </div>
@if ($products->hasPages())

            <nav class="mt-5 d-flex justify-content-center">

                {{ $products->onEachSide(1)->links('vendor.pagination.store') }}

            </nav>

        @endif
</div>


{{-- Variant Modals --}}

@foreach($products as $product)

    @if($product->has_variants)

        <div
            class="modal fade"
            id="variantsModal{{ $product->id }}"
            tabindex="-1">

            <div class="modal-dialog modal-lg">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title">

                            {{ $product->name }}

                        </h5>

                        <button
                            class="btn-close"
                            data-bs-dismiss="modal">
                        </button>

                    </div>

                    <div class="modal-body">

                        <table class="table table-bordered align-middle">

                            <thead>

                                <tr>

                                    <th>Variant</th>
                                    <th>Cost</th>
                                    <th>Sell</th>
                                    <th>Stock</th>

                                </tr>

                            </thead>

                            <tbody>

                            @foreach($product->variants as $variant)

                                <tr>

                                    <td>{{ $variant->name }}</td>

                                    <td>{{ $variant->cost_price }}</td>

                                    <td>{{ $variant->sell_price }}</td>

                                    <td>{{ $variant->stock }}</td>

                                </tr>

                            @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    @endif

@endforeach

@endsection
