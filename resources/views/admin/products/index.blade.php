{{-- @extends(layouts.admin)

@section('title', 'Create Product')

@section('content')

@endsection --}}


@extends('layouts.admin')

@section('title', 'Products')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="mb-0">
            Products
        </h3>

        {{-- <a href="{{ route('products.create') }}" class="btn btn-primary"> --}}

            <i class="bi bi-plus-lg"></i>

            Add Product

        </a>

    </div>


    <div class="card shadow-sm">

        <div class="card-body">

            <!-- Search -->

            <form class="row mb-3">

                <div class="col-md-4">

                    <input
                        type="text"
                        class="form-control"
                        placeholder="Search products...">

                </div>

                <div class="col-auto">

                    <button class="btn btn-outline-primary">

                        Search

                    </button>

                </div>

            </form>


            <!-- Table -->

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>#</th>

                            <th>Name</th>

                            <th>SKU</th>

                            <th>Cost</th>

                            <th>Sell</th>

                            <th>Stock</th>

                            <th>Status</th>

                            <th width="180">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>1</td>

                            <td>Attack Shark X11</td>

                            <td>ERG-001</td>

                            <td>$20</td>

                            <td>$35</td>

                            <td>15</td>

                            <td>

                                <span class="badge bg-success">

                                    Active

                                </span>

                            </td>

                            <td>

                                <button class="btn btn-sm btn-warning">

                                    <i class="bi bi-pencil"></i>

                                </button>

                                <button class="btn btn-sm btn-danger">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection
