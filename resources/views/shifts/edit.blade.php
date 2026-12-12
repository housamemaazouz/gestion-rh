@extends('layouts.app')

@section('title', 'Modifier un shift')
@section('heading', 'Modifier un shift')
@section('subheading', $shift->employee->full_name.' · '.$shift->date->format('d/m/Y'))

@section('content')
    <div class="page-head">
        <div>
            <h2>{{ $shift->employee->full_name }}</h2>
            <div class="sub">{{ $shift->date->locale('fr')->translatedFormat('l j F Y') }} · {{ $shift->type_label }}</div>
        </div>
        <div class="page-actions">
            <a class="btn btn-ghost" href="{{ route('shifts.index', ['week' => $shift->date->toDateString()]) }}">Retour au planning</a>
        </div>
    </div>

    <form method="POST" action="{{ route('shifts.update', $shift) }}" class="card">
        @csrf
        @method('PUT')
        <div class="card-body">
            @include('shifts.form')
        </div>
        <div class="form-actions">
            <a class="btn" href="{{ route('shifts.index', ['week' => $shift->date->toDateString()]) }}">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>

    <div class="card mt-16">
        <div class="card-head">
            <div>
                <h3>Supprimer ce shift</h3>
                <div class="sub">Le créneau sera retiré du planning.</div>
            </div>
        </div>
        <div class="card-body" style="display:flex;justify-content:flex-end">
            <form method="POST" action="{{ route('shifts.destroy', $shift) }}" data-confirm="Supprimer ce shift du planning ?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Supprimer</button>
            </form>
        </div>
    </div>
@endsection
