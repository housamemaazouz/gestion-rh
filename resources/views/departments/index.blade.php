@extends('layouts.app')

@section('title', 'Départements')
@section('heading', 'Départements')
@section('subheading', 'Organisation et effectifs par service')

@section('content')
    <div class="page-head">
        <div>
            <h2>Départements</h2>
            <div class="sub">{{ $departments->total() }} services · {{ $totalEmployees }} employés rattachés</div>
        </div>
        <div class="page-actions">
            @if (auth()->user()->isAdmin())
                <a class="btn btn-primary" href="{{ route('departments.create') }}">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Nouveau département
                </a>
            @endif
        </div>
    </div>

    <div class="card">
        <form class="filters" method="GET" action="{{ route('departments.index') }}" data-autosubmit>
            <div class="field grow">
                <label for="q">Rechercher</label>
                <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Nom, code ou responsable">
            </div>
            <button type="submit" class="btn">Filtrer</button>
        </form>

        @if ($departments->isEmpty())
            <div class="table-empty">Aucun département enregistré.</div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Département</th>
                            <th>Code</th>
                            <th>Responsable</th>
                            <th class="num">Effectif</th>
                            <th class="num">Actifs</th>
                            <th>Statut</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($departments as $department)
                            <tr>
                                <td>
                                    <div class="cell-strong">{{ $department->name }}</div>
                                    <div class="cell-sub">{{ \Illuminate\Support\Str::limit($department->description, 70) }}</div>
                                </td>
                                <td><span class="badge badge-violet">{{ $department->code }}</span></td>
                                <td>{{ $department->manager_name ?? '—' }}</td>
                                <td class="num">{{ $department->employees_count }}</td>
                                <td class="num">{{ $department->active_employees_count }}</td>
                                <td>
                                    <span class="badge {{ $department->is_active ? 'badge-green' : 'badge-gray' }}">{{ $department->is_active ? 'Actif' : 'Inactif' }}</span>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a class="btn btn-sm" href="{{ route('employees.index', ['department' => $department->id]) }}">Employés</a>
                                        @if (auth()->user()->isAdmin())
                                            <a class="btn btn-sm btn-ghost" href="{{ route('departments.edit', $department) }}">Modifier</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $departments])
        @endif
    </div>
@endsection
