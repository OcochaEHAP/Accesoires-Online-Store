@extends('layouts.admin')

@section('title', 'Utilisateurs')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                Gestion des utilisateurs
            </h2>

            <p class="text-muted mb-0">
                Gérez les administrateurs de la boutique.
            </p>

        </div>

        <button
            class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#createUserModal">

            <i class="bi bi-plus-circle me-2"></i>

            Nouvel utilisateur

        </button>

    </div>

    <div class="card shadow-sm border-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>Email</th>

                        <th>Créé le</th>

                        <th width="170">Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($users as $user)

                        <tr>

                            <td>

                                {{ $user->email }}

                            </td>

                            <td>

                                {{ $user->created_at->format('d/m/Y') }}

                            </td>

                            <td>

                                <button
                                    class="btn btn-sm btn-outline-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editUser{{ $user->id }}">

                                    <i class="bi bi-pencil"></i>

                                </button>

                                @if(auth()->id() !== $user->id)

                                    <form
                                        action="{{ route('users.destroy',$user) }}"
                                        method="POST"
                                        class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Supprimer cet utilisateur ?')">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                @else

                                    <button
                                        class="btn btn-sm btn-outline-secondary"
                                        disabled>

                                        <i class="bi bi-person-check"></i>

                                    </button>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="3"
                                class="text-center py-5 text-muted">

                                Aucun utilisateur trouvé.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

{{-- Edit Modals (moved outside the table — a <table> cannot legally contain <div> elements, which was breaking Bootstrap's modal rendering) --}}

@foreach($users as $user)

    <div
        class="modal fade"
        id="editUser{{ $user->id }}"
        tabindex="-1">

        <div class="modal-dialog">

            <form
                action="{{ route('users.update',$user) }}"
                method="POST"
                class="modal-content">

                @csrf
                @method('PUT')

                <div class="modal-header">

                    <h5 class="modal-title">

                        Modifier l'utilisateur

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">

                            Email

                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ $user->email }}"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Name

                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ $user->name }}"
                            required>

                    </div>

                    <div>

                        <label class="form-label">

                            Nouveau mot de passe

                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control">

                        <small class="text-muted">

                            Laissez vide pour conserver le mot de passe actuel.

                        </small>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Annuler

                    </button>

                    <button
                        class="btn btn-primary">

                        Enregistrer

                    </button>

                </div>

            </form>

        </div>

    </div>

@endforeach

{{-- Create User Modal --}}

<div
    class="modal fade"
    id="createUserModal"
    tabindex="-1">

    <div class="modal-dialog">

        <form
            action="{{ route('users.store') }}"
            method="POST"
            class="modal-content">

            @csrf

            <div class="modal-header">

                <h5 class="modal-title">

                    Nouvel utilisateur

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <div class="mb-3">

                    <label class="form-label">

                        Email

                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Name

                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        required>

                </div>

                <div>

                    <label class="form-label">

                        Mot de passe

                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required>

                </div>

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    Annuler

                </button>

                <button
                    class="btn btn-primary">

                    Créer

                </button>

            </div>

        </form>

    </div>

</div>

@endsection
