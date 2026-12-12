@extends('layouts.app')

@section('title', 'Nouvel employé')
@section('heading', 'Nouvel employé')
@section('subheading', 'Créer une fiche de personnel')

@section('content')
    <div class="page-head">
        <div>
            <h2>Fiche de l'employé</h2>
            <div class="sub">Renseignez les informations contractuelles et administratives.</div>
        </div>
        <div class="page-actions">
            <a class="btn btn-ghost" href="{{ route('employees.index') }}">Annuler</a>
        </div>
    </div>

    <form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data" class="card">
        @csrf
        <div class="card-body">
            @include('employees.form')
        </div>
        <div class="form-actions">
            <a class="btn" href="{{ route('employees.index') }}">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer l'employé</button>
        </div>
    </form>
@endsection
