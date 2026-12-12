@extends('layouts.app')

@section('title', 'Ajouter un shift')
@section('heading', 'Ajouter un shift')
@section('subheading', 'Planning hebdomadaire')

@section('content')
    <div class="page-head">
        <div>
            <h2>Nouveau créneau</h2>
            <div class="sub">Un seul shift par employé et par jour.</div>
        </div>
        <div class="page-actions">
            <a class="btn btn-ghost" href="{{ route('shifts.index') }}">Retour au planning</a>
        </div>
    </div>

    <form method="POST" action="{{ route('shifts.store') }}" class="card">
        @csrf
        <div class="card-body">
            @include('shifts.form')
        </div>
        <div class="form-actions">
            <a class="btn" href="{{ route('shifts.index') }}">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer le shift</button>
        </div>
    </form>
@endsection
