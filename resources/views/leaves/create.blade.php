@extends('layouts.app')

@section('title', 'Nouvelle demande de congé')
@section('heading', 'Nouvelle demande de congé')
@section('subheading', 'Enregistrer une demande pour un employé')

@section('content')
    <div class="page-head">
        <div>
            <h2>Demande de congé</h2>
            <div class="sub">La demande est créée en attente, puis validée ou refusée par le service RH.</div>
        </div>
        <div class="page-actions">
            <a class="btn btn-ghost" href="{{ route('leaves.index') }}">Retour</a>
        </div>
    </div>

    <form method="POST" action="{{ route('leaves.store') }}" class="card">
        @csrf
        <div class="card-body">
            <div class="form-grid">
                <div class="field">
                    <label for="employee_id">Employé *</label>
                    <select id="employee_id" name="employee_id" required class="@error('employee_id') has-error @enderror">
                        <option value="">Choisir un employé</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}" @selected(old('employee_id', $leave->employee_id) == $employee->id)>
                                {{ $employee->full_name }} — solde {{ $employee->leaveBalance()['remaining'] }} j
                            </option>
                        @endforeach
                    </select>
                    @error('employee_id')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="type">Type de congé *</label>
                    <select id="type" name="type" class="@error('type') has-error @enderror">
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}" @selected(old('type', $leave->type) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('type')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="start_date">Du *</label>
                    <input id="start_date" type="date" name="start_date" value="{{ old('start_date', optional($leave->start_date)->format('Y-m-d')) }}" required class="@error('start_date') has-error @enderror">
                    @error('start_date')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="end_date">Au *</label>
                    <input id="end_date" type="date" name="end_date" value="{{ old('end_date', optional($leave->end_date)->format('Y-m-d')) }}" required class="@error('end_date') has-error @enderror">
                    @error('end_date')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="field span-2">
                    <label for="reason">Motif</label>
                    <textarea id="reason" name="reason" placeholder="Précisez si nécessaire (congé planifié, événement familial…)" class="@error('reason') has-error @enderror">{{ old('reason') }}</textarea>
                    @error('reason')<span class="error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>
        <div class="form-actions">
            <a class="btn" href="{{ route('leaves.index') }}">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer la demande</button>
        </div>
    </form>
@endsection
