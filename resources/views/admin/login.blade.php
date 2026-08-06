@extends('layouts.app')

@section('content')

<div class="container">

    <div class="row justify-content-center vh-100 align-items-center">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-body p-5">

                    <h2 class="text-center mb-4">
                        Admin ErebusGear
                    </h2>

                    <form method="POST" action="{{ route('admin.login.store') }}">

                        @csrf

                        <div class="mb-3">

                            <label>Email</label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                required
                            >

                        </div>

                        <div class="mb-4">

                            <label>Mot de passe</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required
                            >

                        </div>

                        <button class="btn btn-primary w-100">

                            Se connecter

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
