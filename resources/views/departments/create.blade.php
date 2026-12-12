@extends('layouts.app')

@section('title', 'Nouveau département')
@section('heading', 'Nouveau département')
@section('subheading', 'Créer un service')

@section('content')
    <div class="page-head">
        <div>
            <h2>Informations du département</h2>
            <div class="sub">Le code sert à identifier le service dans les tableaux et les fiches.</div>
        </div>
        <div class="page-actions">
            <a class="btn btn-ghost" href="{{ route('departments.index') }}">Annuler</a>
        </div>
    </div>

    <form method="POST" action="{{ route('departments.store') }}" class="card">
        @csrf
        <div class="card-body">
            @include('departments.form')
        </div>
        <div class="form-actions">
            <a class="btn" href="{{ route('departments.index') }}">Annuler</a>
            <button type="submit" class="btn btn-primary">Créer le département</button>
        </div>
    </form>
@endsection
