@extends('layouts.app')

@section('title', 'Employés')
@section('heading', 'Employés')
@section('subheading', 'Effectif, contrats et affectations')

@section('content')
    <div class="page-head">
        <div>
            <h2>Liste du personnel</h2>
            <div class="sub">{{ $summary['total'] }} employés · {{ $summary['active'] }} actifs · {{ $summary['inactive'] }} inactifs · {{ $summary['suspended'] }} suspendus</div>
        </div>
        <div class="page-actions">
            @if (auth()->user()->isAdmin())
                <a class="btn btn-primary" href="{{ route('employees.create') }}">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Nouvel employé
                </a>
            @endif
        </div>
    </div>

    <div class="card">
        <form class="filters" method="GET" action="{{ route('employees.index') }}" data-autosubmit>
            <div class="field grow">
                <label for="q">Rechercher</label>
                <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Nom, matricule, poste, e-mail">
            </div>
            <div class="field">
                <label for="department">Département</label>
                <select id="department" name="department">
                    <option value="">Tous</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected(request('department') == $department->id)>{{ $department->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="status">Statut</label>
                <select id="status" name="status">
                    <option value="">Tous</option>
                    @foreach (\App\Models\Employee::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="contract">Contrat</label>
                <select id="contract" name="contract">
                    <option value="">Tous</option>
                    @foreach (\App\Models\Employee::CONTRACT_TYPES as $type)
                        <option value="{{ $type }}" @selected(request('contract') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn">Filtrer</button>
            @if (request()->hasAny(['q', 'department', 'status', 'contract']))
                <a class="btn btn-ghost" href="{{ route('employees.index') }}">Réinitialiser</a>
            @endif
        </form>

        @if ($employees->isEmpty())
            <div class="table-empty">Aucun employé ne correspond à ces critères.</div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Employé</th>
                            <th>Matricule</th>
                            <th>Département</th>
                            <th>Contrat</th>
                            <th>Embauche</th>
                            <th>Statut</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td>
                                    <div class="person">
                                        @include('partials.avatar', ['employee' => $employee])
                                        <div>
                                            <div class="name"><a href="{{ route('employees.show', $employee) }}">{{ $employee->full_name }}</a></div>
                                            <div class="sub">{{ $employee->position }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="nowrap cell-sub">{{ $employee->matricule }}</td>
                                <td>{{ $employee->department?->name ?? '—' }}</td>
                                <td><span class="badge badge-gray">{{ $employee->contract_type }}</span></td>
                                <td class="nowrap">{{ $employee->hire_date->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge {{ $employee->status === 'actif' ? 'badge-green' : ($employee->status === 'suspendu' ? 'badge-amber' : 'badge-gray') }}">
                                        {{ $employee->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a class="btn btn-sm" href="{{ route('employees.show', $employee) }}">Fiche</a>
                                        @if (auth()->user()->isAdmin())
                                            <a class="btn btn-sm btn-ghost" href="{{ route('employees.edit', $employee) }}">Modifier</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $employees])
        @endif
    </div>
@endsection
