@extends('layouts.app')

@section('title', 'Modifier '.$department->name)
@section('heading', 'Modifier un département')
@section('subheading', $department->name.' · '.$department->code)

@section('content')
    <div class="page-head">
        <div>
            <h2>{{ $department->name }}</h2>
            <div class="sub">{{ $department->employees()->count() }} employé(s) rattaché(s).</div>
        </div>
        <div class="page-actions">
            <a class="btn btn-ghost" href="{{ route('departments.index') }}">Retour</a>
        </div>
    </div>

    <form method="POST" action="{{ route('departments.update', $department) }}" class="card">
        @csrf
        @method('PUT')
        <div class="card-body">
            @include('departments.form')
        </div>
        <div class="form-actions">
            <a class="btn" href="{{ route('departments.index') }}">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>

    <div class="card mt-16">
        <div class="card-head">
            <div>
                <h3>Suppression</h3>
                <div class="sub">Un département qui contient encore des employés ne peut pas être supprimé.</div>
            </div>
        </div>
        <div class="card-body" style="display:flex;justify-content:flex-end">
            <form method="POST" action="{{ route('departments.destroy', $department) }}" data-confirm="Supprimer le département {{ $department->name }} ?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Supprimer ce département</button>
            </form>
        </div>
    </div>
@endsection
