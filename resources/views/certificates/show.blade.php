@extends('layouts.app')

@section('title', 'Certificat '.$certificate->reference)
@section('heading', 'Certificat de travail')
@section('subheading', $certificate->reference.' · '.$certificate->employee->full_name)

@section('content')
    <div class="print-toolbar">
        <a class="btn" href="{{ route('certificates.index') }}">Retour au registre</a>
        <a class="btn" href="{{ route('employees.show', $certificate->employee) }}">Fiche employé</a>
        <a class="btn btn-primary" href="{{ route('certificates.pdf', $certificate) }}">Télécharger le PDF</a>
    </div>

    @include('certificates.document', ['certificate' => $certificate])
@endsection
