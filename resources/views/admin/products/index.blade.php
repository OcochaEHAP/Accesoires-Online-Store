@extends('layouts.app')

@section('content')
    @php
        $hasFilters = request()->filled('search') || request()->filled('type') || request()->filled('status');
    @endphp

    <style>
        .product-page {
            max-width: 1150px;
            margin: 0 auto;
        }

        .product-page .page-title {
            font-weight: 700;
            letter-spacing: -0.6px;
        }

        .product-card {
            border: 1px solid #e9edf2;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(20, 30, 50, .035);
            overflow: hidden;
        }

        .product-card .card-header {
            background: transparent;
            border-bottom: 1px solid #edf0f4;
            padding: 20px 22px;
        }

        .product-card .card-body {
            padding: 22px;
        }

        .product-card .form-control,
        .product-card .form-select {
            border-color: #dfe4ea;
            border-radius: 9px;
            padding: 11px 13px;
        }

        .product-card .form-control:focus,
        .product-card .form-select:focus {
            border-color: #6478e8;
            box-shadow: 0 0 0 3px rgba(100, 120, 232, .12);
        }

        .field-label {
            font-size: .875rem;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .muted-help {
            color: #8a94a3;
            font-size: .8rem;
            margin-top: 6px;
        }

        .filter-card {
            background: #fafbfc;
            border: 1px solid #e9edf2;
            border-radius: 11px;
            padding: 17px;
        }

        .product-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .product-table thead th {
            font-size: .78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: #8a94a3;
            padding: 12px 16px;
            border-bottom: 1px solid #edf0f4;
            background: #fafbfc;
            white-space: nowrap;
        }

        .product-table tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f3f7;
            vertical-align: middle;
        }

        .product-table tbody tr:last-child td {
            border-bottom: none;
        }

        .product-table tbody tr:hover {
            background: #fafbff;
        }

        .product-thumb {
            width: 52px;
            height: 52px;
            object-fit: cover;
            border-radius: 9px;
            border: 1px solid #e9edf2;
            background: #f6f8fb;
        }

        .product-thumb-placeholder {
            width: 52px;
            height: 52px;
            border-radius: 9px;
            border: 1px dashed #dce2eb;
            background: #fafbfc;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #b8c0cc;
        }

        .product-name {
            font-weight: 600;
            color: #1f2937;
            text-decoration: none;
        }

        .product-name:hover {
            color: #6478e8;
        }

        .badge-soft {
            font-size: .72rem;
            font-weight: 600;
            padding: 5px 9px;
            border-radius: 7px;
        }

        .badge-soft-success {
            background: #e8f7ef;
            color: #1f9d6b;
        }

        .badge-soft-danger {
            background: #fdeceb;
            color: #d9534f;
        }

        .badge-soft-warning {
            background: #fdf5e6;
            color: #b98116;
        }

        .badge-soft-info {
            background: #e8f1fd;
            color: #3b7dd8;
        }

        .badge-soft-gray {
            background: #f0f2f5;
            color: #6b7280;
        }

        .empty-state {
            padding: 60px 20px;
            text-align: center;
        }

        .empty-state i {
            font-size: 3rem;
            color: #c9d0da;
        }

        .pagination-wrap {
            padding: 16px 22px;
            border-top: 1px solid #edf0f4;
            background: #fafbfc;
        }

        .table-actions .btn {
            padding: 5px 9px;
            border-radius: 7px;
            font-size: .8rem;
        }
    </style>

    <div class="container-fluid product-page py-3">

        {{-- Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
    <div class="page-eyebrow">
        <i class="bi bi-grid-1x2 me-1"></i>
        Catalog · Products
    </div>

    <div class="d-flex align-items-center gap-3 flex-wrap mb-1">
        <h3 class="page-title mb-0">Products</h3>

        <span class="stat-chip">
            <i class="bi bi-box"></i>
            {{ $products->total() }} items
        </span>
    </div>

    <p class="page-subtitle mb-0">
        Manage your product catalog, pricing and options.
    </p>
</div>

<style>
    .page-eyebrow {
        display: inline-flex;
        align-items: center;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .6px;
        text-transform: uppercase;
        color: #6478e8;
        margin-bottom: 8px;
    }

    .page-title {
        font-weight: 800;
        letter-spacing: -0.8px;
        color: #0f172a;
    }

    .stat-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: .75rem;
        font-weight: 600;
        color: #6478e8;
        background: #eef0fe;
        border: 1px solid #dfe3fd;
        padding: 5px 10px;
        border-radius: 8px;
    }

    .page-subtitle {
        color: #64748b;
        font-size: .9rem;
        font-weight: 500;
    }
</style>
</div>

<style>
    .page-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #eef0fe;
        color: #6478e8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }
</style>

            <a href="{{ route('products.create') }}" class="btn btn-primary rounded-3 px-4">
                <i class="bi bi-plus-lg me-1"></i>
                Create product
            </a>
        </div>

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="alert alert-success border-0 rounded-3 mb-4 d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger border-0 rounded-3 mb-4 d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        {{-- Filters --}}
        <div class="card product-card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('products.index') }}">
                    <div class="row g-3 align-items-end">

                        <div class="col-md-5">
                            <label class="field-label">Search</label>
                            <input type="text" name="search" class="form-control"
                                placeholder="Search by product name..." value="{{ request('search') }}">
                        </div>

                        <div class="col-md-3">
                            <label class="field-label">Type</label>
                            <select name="type" class="form-select">
                                <option value="">All types</option>
                                <option value="simple" @selected(request('type') === 'simple')>
                                    Simple
                                </option>
                                <option value="configurable" @selected(request('type') === 'configurable')>
                                    Configurable
                                </option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="field-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">All</option>
                                <option value="in_stock" @selected(request('status') === 'in_stock')>
                                    In stock
                                </option>
                                <option value="out_of_stock" @selected(request('status') === 'out_of_stock')>
                                    Out of stock
                                </option>
                            </select>
                        </div>

                        <div class="col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-primary rounded-3 flex-grow-1">
                                <i class="bi bi-funnel me-1"></i>
                                Filter
                            </button>

                            @if ($hasFilters)
                                <a href="{{ route('products.index') }}" class="btn btn-light rounded-3"
                                    title="Clear filters">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Products table --}}
        <div class="card product-card">

            @if ($products->count())
                <div class="table-responsive">
                    <table class="product-table">
                        <thead>
                            <tr>
                                <th style="width: 70px;">Image</th>
                                <th>Product</th>
                                <th>Type</th>
                                <th>Cost price</th>
                                <th>Selling price</th>

                                <th>Created</th>
                                <th style="width: 140px;" class="text-end">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($products as $product)
                                @php
                                    $primaryImage = $product->images->first();

                                    $totalStock = $product->stock ?? 0;

                                    $isConfigurable = $product->has_options;
                                @endphp

                                <tr>
                                    {{-- Image --}}
                                    <td>
                                        @if ($primaryImage)
                                            <img src="{{ Storage::disk('public')->url('app/public/products/' . $primaryImage->image) }}"
                                                alt="{{ $product->name }}" class="product-thumb">
                                        @else
                                            <div class="product-thumb-placeholder">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Name + description --}}
                                    <td>
                                        <a href="{{ route('products.edit', $product) }}" class="product-name d-block">
                                            {{ $product->name }}
                                        </a>


                                    </td>

                                    {{-- Type --}}
                                    <td>
                                        @if ($isConfigurable)
                                            <span class="badge-soft badge-soft-info">
                                                <i class="bi bi-sliders me-1"></i>
                                                Configurable
                                            </span>
                                        @else
                                            <span class="badge-soft badge-soft-gray">
                                                Simple
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Cost price --}}
                                    <td>
                                        <span class="text-muted">
                                            {{ number_format($product->cost_price, 2) }}
                                        </span>
                                    </td>

                                    {{-- Selling price --}}
                                    <td>
                                        @if ($product->sell_price)
                                            <strong>
                                                {{ number_format($product->sell_price, 2) }}
                                            </strong>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>



                                    {{-- Created --}}
                                    <td>
                                        <small class="text-muted">
                                            {{ $product->created_at->format('M d, Y') }}
                                        </small>
                                    </td>

                                    {{-- Actions --}}
                                    <td class="text-end">
                                        <div class="table-actions d-flex justify-content-end gap-1">
                                            <a href="{{ route('products.edit', $product) }}"
                                                class="btn btn-outline-secondary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('products.destroy', $product) }}" method="POST"
                                                onsubmit="return confirm('Delete this product? This cannot be undone.')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($products->hasPages())
                    <div class="pagination-wrap">
                        {{ $products->withQueryString()->links() }}
                    </div>
                @endif
            @else
                {{-- Empty state --}}
                <div class="empty-state">
                    <i class="bi bi-box-seam"></i>

                    <h5 class="fw-bold mt-3 mb-1">
                        {{ $hasFilters ? 'No products match your filters' : 'No products yet' }}
                    </h5>

                    <p class="text-muted mb-3">
                        {{ $hasFilters ? 'Try adjusting or clearing your filters.' : 'Get started by creating your first product.' }}
                    </p>

                    @if ($hasFilters)
                        <a href="{{ route('products.index') }}" class="btn btn-light rounded-3 me-2">
                            Clear filters
                        </a>
                    @endif

                    <a href="{{ route('products.create') }}" class="btn btn-primary rounded-3">
                        <i class="bi bi-plus-lg me-1"></i>
                        Create product
                    </a>
                </div>
            @endif

        </div>
    </div>
@endsection
