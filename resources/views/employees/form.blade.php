<div class="form-grid">
    <div class="field">
        <label for="first_name">Prénom *</label>
        <input id="first_name" type="text" name="first_name" value="{{ old('first_name', $employee->first_name) }}" required class="@error('first_name') has-error @enderror">
        @error('first_name')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="last_name">Nom *</label>
        <input id="last_name" type="text" name="last_name" value="{{ old('last_name', $employee->last_name) }}" required class="@error('last_name') has-error @enderror">
        @error('last_name')<span class="error">{{ $message }}</span>@enderror
    </div>

    <div class="field">
        <label for="matricule">Matricule *</label>
        <input id="matricule" type="text" name="matricule" value="{{ old('matricule', $employee->matricule) }}" required class="@error('matricule') has-error @enderror">
        @error('matricule')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="position">Poste *</label>
        <input id="position" type="text" name="position" value="{{ old('position', $employee->position) }}" required class="@error('position') has-error @enderror">
        @error('position')<span class="error">{{ $message }}</span>@enderror
    </div>

    <div class="field">
        <label for="email">E-mail professionnel</label>
        <input id="email" type="email" name="email" value="{{ old('email', $employee->email) }}" class="@error('email') has-error @enderror">
        @error('email')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="phone">Téléphone</label>
        <input id="phone" type="text" name="phone" value="{{ old('phone', $employee->phone) }}" placeholder="+212 6 12 34 56 78" class="@error('phone') has-error @enderror">
        @error('phone')<span class="error">{{ $message }}</span>@enderror
    </div>

    <div class="field">
        <label for="department_id">Département</label>
        <select id="department_id" name="department_id" class="@error('department_id') has-error @enderror">
            <option value="">Non affecté</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" @selected(old('department_id', $employee->department_id) == $department->id)>{{ $department->name }}</option>
            @endforeach
        </select>
        @error('department_id')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="contract_type">Type de contrat *</label>
        <select id="contract_type" name="contract_type" class="@error('contract_type') has-error @enderror">
            @foreach (\App\Models\Employee::CONTRACT_TYPES as $type)
                <option value="{{ $type }}" @selected(old('contract_type', $employee->contract_type) === $type)>{{ $type }}</option>
            @endforeach
        </select>
        @error('contract_type')<span class="error">{{ $message }}</span>@enderror
    </div>

    <div class="field">
        <label for="hire_date">Date d'embauche *</label>
        <input id="hire_date" type="date" name="hire_date" value="{{ old('hire_date', optional($employee->hire_date)->format('Y-m-d')) }}" required class="@error('hire_date') has-error @enderror">
        @error('hire_date')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="end_date">Date de fin (CDD / stage)</label>
        <input id="end_date" type="date" name="end_date" value="{{ old('end_date', optional($employee->end_date)->format('Y-m-d')) }}" class="@error('end_date') has-error @enderror">
        @error('end_date')<span class="error">{{ $message }}</span>@enderror
    </div>

    <div class="field">
        <label for="status">Statut *</label>
        <select id="status" name="status" class="@error('status') has-error @enderror">
            @foreach (\App\Models\Employee::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $employee->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="annual_leave_days">Droit annuel aux congés (jours) *</label>
        <input id="annual_leave_days" type="number" name="annual_leave_days" min="0" max="60" value="{{ old('annual_leave_days', $employee->annual_leave_days ?? 18) }}" required class="@error('annual_leave_days') has-error @enderror">
        @error('annual_leave_days')<span class="error">{{ $message }}</span>@enderror
    </div>

    <div class="field">
        <label for="salary">Salaire brut mensuel (DH)</label>
        <input id="salary" type="number" step="0.01" min="0" name="salary" value="{{ old('salary', $employee->salary) }}" class="@error('salary') has-error @enderror">
        @error('salary')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="birth_date">Date de naissance</label>
        <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date', optional($employee->birth_date)->format('Y-m-d')) }}" class="@error('birth_date') has-error @enderror">
        @error('birth_date')<span class="error">{{ $message }}</span>@enderror
    </div>

    <div class="field span-2">
        <label for="address">Adresse</label>
        <input id="address" type="text" name="address" value="{{ old('address', $employee->address) }}" class="@error('address') has-error @enderror">
        @error('address')<span class="error">{{ $message }}</span>@enderror
    </div>

    <div class="field">
        <label for="photo">Photo</label>
        <input id="photo" type="file" name="photo" accept="image/*" class="@error('photo') has-error @enderror">
        <span class="hint">JPG, PNG ou WebP, 2 Mo maximum.</span>
        @error('photo')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label>Photo actuelle</label>
        @if ($employee->exists)
            @include('partials.avatar', ['employee' => $employee, 'size' => 'avatar-lg'])
        @else
            <span class="hint">Aucune photo pour le moment.</span>
        @endif
    </div>

    <div class="field span-2">
        <label for="notes">Notes internes</label>
        <textarea id="notes" name="notes" class="@error('notes') has-error @enderror">{{ old('notes', $employee->notes) }}</textarea>
        @error('notes')<span class="error">{{ $message }}</span>@enderror
    </div>
</div>
