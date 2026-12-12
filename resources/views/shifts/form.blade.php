<div class="form-grid">
    <div class="field">
        <label for="employee_id">Employé *</label>
        <select id="employee_id" name="employee_id" required class="@error('employee_id') has-error @enderror">
            <option value="">Choisir un employé</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" @selected(old('employee_id', $shift->employee_id) == $employee->id)>
                    {{ $employee->full_name }} — {{ $employee->department?->name ?? 'sans département' }}
                </option>
            @endforeach
        </select>
        @error('employee_id')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="date">Date *</label>
        <input id="date" type="date" name="date" value="{{ old('date', optional($shift->date)->format('Y-m-d')) }}" required class="@error('date') has-error @enderror">
        @error('date')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="type">Type de shift *</label>
        <select id="type" name="type" class="@error('type') has-error @enderror">
            @foreach ($types as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $shift->type) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('type')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="location">Lieu</label>
        <input id="location" type="text" name="location" value="{{ old('location', $shift->location) }}" placeholder="Siège, atelier, site client…" class="@error('location') has-error @enderror">
        @error('location')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="start_time">Heure de début</label>
        <input id="start_time" type="time" name="start_time" value="{{ old('start_time', $shift->start_time ? substr($shift->start_time, 0, 5) : '') }}" class="@error('start_time') has-error @enderror">
        @error('start_time')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="end_time">Heure de fin</label>
        <input id="end_time" type="time" name="end_time" value="{{ old('end_time', $shift->end_time ? substr($shift->end_time, 0, 5) : '') }}" class="@error('end_time') has-error @enderror">
        @error('end_time')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field span-2">
        <label for="notes">Notes</label>
        <textarea id="notes" name="notes" class="@error('notes') has-error @enderror">{{ old('notes', $shift->notes) }}</textarea>
        @error('notes')<span class="error">{{ $message }}</span>@enderror
    </div>
</div>
<p class="small muted mt-16">Les horaires ne sont pas obligatoires pour un jour de repos.</p>
