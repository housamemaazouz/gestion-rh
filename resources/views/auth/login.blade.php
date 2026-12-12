@extends('layouts.guest')

@section('title', 'Connexion')

@section('content')
<div class="login-shell">
    <section class="login-brand">
        <div class="brand">
            <span class="brand-mark">GR</span>
            <span class="brand-text">
                <strong>GestRH</strong>
                <span>{{ config('company.name') }}</span>
            </span>
        </div>

        <div>
            <h2>La gestion du personnel,<br>simplifiée au quotidien.</h2>
            <p>Un seul espace pour suivre les effectifs, les congés, les plannings, les présences et les documents administratifs.</p>
        </div>

        <div class="login-features">
            <div class="login-feature"><span class="tick">✓</span><span>Effectifs et organigramme à jour, département par département.</span></div>
            <div class="login-feature"><span class="tick">✓</span><span>Demandes de congés avec solde, validation et historique.</span></div>
            <div class="login-feature"><span class="tick">✓</span><span>Planning hebdomadaire des shifts, y compris le travail en 3x8.</span></div>
            <div class="login-feature"><span class="tick">✓</span><span>Pointage des arrivées et départs, vue mensuelle des absences.</span></div>
            <div class="login-feature"><span class="tick">✓</span><span>Certificat de travail généré en PDF en un clic.</span></div>
        </div>

        <div class="foot">© {{ now()->year }} {{ config('company.name') }} — Application interne de gestion des ressources humaines.</div>
    </section>

    <section class="login-form">
        <div class="login-card">
            <div>
                <h1>Connexion</h1>
                <p class="sub">Accédez à votre espace RH avec vos identifiants professionnels.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <strong>Connexion impossible</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success" role="status"><span>{{ session('success') }}</span></div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="stack" style="gap:14px">
                @csrf
                <div class="field">
                    <label for="email">Adresse e-mail</label>
                    <input id="email" type="email" name="email" value="{{ old('email', 'admin@gestrh.test') }}" required autofocus autocomplete="username" class="@error('email') has-error @enderror">
                </div>
                <div class="field">
                    <label for="password">Mot de passe</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" class="@error('password') has-error @enderror">
                </div>
                <label class="checkbox">
                    <input type="checkbox" name="remember" value="1">
                    Se souvenir de moi
                </label>
                <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
            </form>

            <div class="demo-box">
                <span><strong>Comptes de démonstration</strong></span>
                <span>Administrateur : <code>admin@gestrh.test</code> / <code>password</code></span>
                <span>Manager RH : <code>manager@gestrh.test</code> / <code>password</code></span>
            </div>
        </div>
    </section>
</div>
@endsection
