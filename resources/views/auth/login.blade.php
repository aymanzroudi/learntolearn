@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h4 mb-3">Connexion</h2>

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input class="form-control" type="password" name="password" required>
                    </div>
                    <div class="d-grid">
                        <button class="btn btn-primary" type="submit">Se connecter</button>
                    </div>
                </form>

                <div class="text-center mt-3">
                    <a href="{{ route('register') }}">Créer un compte</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
