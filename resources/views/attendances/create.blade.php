@extends('layouts.app')

@section('title', 'Saisie d\'un pointage')
@section('heading', 'Saisie manuelle')
@section('subheading', 'Corriger ou ajouter un pointage')

@section('content')
    <div class="page-head">
        <div>
            <h2>Pointage</h2>
            <div class="sub">Un seul pointage par employé et par jour : la saisie remplace l'enregistrement existant.</div>
        </div>
        <div class="page-actions">
            <a class="btn btn-ghost" href="{{ route('attendances.index') }}">Retour</a>
        </div>
    </div>

    <form method="POST" action="{{ route('attendances.store') }}" class="card">
        @csrf
        <div class="card-body">
            <div class="form-grid">
                <div class="field">
                    <label for="employee_id">Employé *</label>
                    <select id="employee_id" name="employee_id" required class="@error('employee_id') has-error @enderror">
                        <option value="">Choisir un employé</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}" @selected(old('employee_id', $attendance->employee_id) == $employee->id)>{{ $employee->full_name }}</option>
                        @endforeach
                    </select>
                    @error('employee_id')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="date">Date *</label>
                    <input id="date" type="date" name="date" value="{{ old('date', optional($attendance->date)->format('Y-m-d')) }}" required class="@error('date') has-error @enderror">
                    @error('date')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="status">Statut *</label>
                    <select id="status" name="status" class="@error('status') has-error @enderror">
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $attendance->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="check_in">Heure d'arrivée</label>
                    <input id="check_in" type="time" name="check_in" value="{{ old('check_in', $attendance->check_in ? substr($attendance->check_in, 0, 5) : '') }}" class="@error('check_in') has-error @enderror">
                    @error('check_in')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="check_out">Heure de sortie</label>
                    <input id="check_out" type="time" name="check_out" value="{{ old('check_out', $attendance->check_out ? substr($attendance->check_out, 0, 5) : '') }}" class="@error('check_out') has-error @enderror">
                    @error('check_out')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="field span-2">
                    <label for="notes">Note</label>
                    <textarea id="notes" name="notes" class="@error('notes') has-error @enderror">{{ old('notes', $attendance->notes) }}</textarea>
                    @error('notes')<span class="error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>
        <div class="form-actions">
            <a class="btn" href="{{ route('attendances.index') }}">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer le pointage</button>
        </div>
    </form>
@endsection
