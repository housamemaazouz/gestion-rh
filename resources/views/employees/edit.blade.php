@extends('layouts.app')

@section('title', 'Modifier '.$employee->full_name)
@section('heading', 'Modifier un employé')
@section('subheading', $employee->matricule.' · '.$employee->position)

@section('content')
    <div class="page-head">
        <div>
            <h2>{{ $employee->full_name }}</h2>
            <div class="sub">Mettre à jour la fiche de personnel.</div>
        </div>
        <div class="page-actions">
            <a class="btn btn-ghost" href="{{ route('employees.show', $employee) }}">Voir la fiche</a>
        </div>
    </div>

    <form method="POST" action="{{ route('employees.update', $employee) }}" enctype="multipart/form-data" class="card">
        @csrf
        @method('PUT')
        <div class="card-body">
            @include('employees.form')
        </div>
        <div class="form-actions">
            <a class="btn" href="{{ route('employees.show', $employee) }}">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
        </div>
    </form>

    @if (auth()->user()->isAdmin())
        <div class="card mt-16">
            <div class="card-head">
                <div>
                    <h3>Zone sensible</h3>
                    <div class="sub">La suppression efface aussi les shifts, congés, pointages et certificats liés.</div>
                </div>
            </div>
            <div class="card-body" style="display:flex;justify-content:flex-end">
                <form method="POST" action="{{ route('employees.destroy', $employee) }}" data-confirm="Supprimer définitivement {{ $employee->full_name }} et ses données liées ?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Supprimer cet employé</button>
                </form>
            </div>
        </div>
    @endif
@endsection
