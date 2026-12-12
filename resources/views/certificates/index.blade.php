@extends('layouts.app')

@section('title', 'Certificats de travail')
@section('heading', 'Certificats de travail')
@section('subheading', 'Génération et historique des attestations')

@section('content')
    <div class="page-head">
        <div>
            <h2>Certificats délivrés</h2>
            <div class="sub">{{ $certificates->total() }} certificat(s) · {{ $thisYear }} cette année</div>
        </div>
        <div class="page-actions">
            <a class="btn btn-primary" href="{{ route('certificates.create') }}">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Générer un certificat
            </a>
        </div>
    </div>

    <div class="card">
        <form class="filters" method="GET" action="{{ route('certificates.index') }}" data-autosubmit>
            <div class="field grow">
                <label for="q">Rechercher</label>
                <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Référence ou nom de l'employé">
            </div>
            <div class="field">
                <label for="employee">Employé</label>
                <select id="employee" name="employee">
                    <option value="">Tous</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}" @selected(request('employee') == $employee->id)>{{ $employee->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn">Filtrer</button>
        </form>

        @if ($certificates->isEmpty())
            <div class="table-empty">Aucun certificat pour le moment.</div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Employé</th>
                            <th>Objet</th>
                            <th>Émis le</th>
                            <th>Établi par</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($certificates as $certificate)
                            <tr>
                                <td class="cell-strong nowrap">{{ $certificate->reference }}</td>
                                <td>
                                    <div class="person">
                                        @include('partials.avatar', ['employee' => $certificate->employee, 'size' => 'avatar-sm'])
                                        <div>
                                            <div class="name"><a href="{{ route('employees.show', $certificate->employee) }}">{{ $certificate->employee->full_name }}</a></div>
                                            <div class="sub">{{ $certificate->employee->position }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $certificate->purpose_label }}</td>
                                <td class="nowrap">{{ $certificate->issued_on->format('d/m/Y') }}</td>
                                <td class="cell-sub">{{ $certificate->issuedBy?->name ?? '—' }}</td>
                                <td>
                                    <div class="row-actions">
                                        <a class="btn btn-sm" href="{{ route('certificates.show', $certificate) }}">Aperçu</a>
                                        <a class="btn btn-sm btn-primary" href="{{ route('certificates.pdf', $certificate) }}">PDF</a>
                                        <form method="POST" action="{{ route('certificates.destroy', $certificate) }}" data-confirm="Supprimer ce certificat ?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-ghost">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $certificates])
        @endif
    </div>
@endsection
