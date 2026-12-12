@extends('layouts.app')

@section('title', 'Générer un certificat')
@section('heading', 'Certificat de travail')
@section('subheading', 'Générer une attestation pour un employé')

@section('content')
    <div class="page-head">
        <div>
            <h2>Nouveau certificat</h2>
            <div class="sub">Le document reprend les informations de la fiche employé et les coordonnées de la société.</div>
        </div>
        <div class="page-actions">
            <a class="btn btn-ghost" href="{{ route('certificates.index') }}">Retour</a>
        </div>
    </div>

    <form method="POST" action="{{ route('certificates.store') }}" class="card">
        @csrf
        <div class="card-body">
            <div class="form-grid">
                <div class="field">
                    <label for="employee_id">Employé *</label>
                    <select id="employee_id" name="employee_id" required class="@error('employee_id') has-error @enderror">
                        <option value="">Choisir un employé</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}" @selected(old('employee_id', $certificate->employee_id) == $employee->id)>
                                {{ $employee->full_name }} — {{ $employee->position }}
                            </option>
                        @endforeach
                    </select>
                    @error('employee_id')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="issued_on">Date d'émission *</label>
                    <input id="issued_on" type="date" name="issued_on" value="{{ old('issued_on', optional($certificate->issued_on)->format('Y-m-d')) }}" required class="@error('issued_on') has-error @enderror">
                    @error('issued_on')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="field span-2">
                    <label for="purpose">Objet du certificat *</label>
                    <select id="purpose" name="purpose" class="@error('purpose') has-error @enderror">
                        @foreach ($purposes as $value => $label)
                            <option value="{{ $value }}" @selected(old('purpose', $certificate->purpose) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <span class="hint">L'objet est repris dans le corps du certificat et dans le registre.</span>
                    @error('purpose')<span class="error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>
        <div class="form-actions">
            <a class="btn" href="{{ route('certificates.index') }}">Annuler</a>
            <button type="submit" class="btn btn-primary">Générer le certificat</button>
        </div>
    </form>
@endsection
