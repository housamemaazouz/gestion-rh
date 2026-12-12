<div class="form-grid">
    <div class="field">
        <label for="name">Nom du département *</label>
        <input id="name" type="text" name="name" value="{{ old('name', $department->name) }}" required class="@error('name') has-error @enderror">
        @error('name')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="code">Code *</label>
        <input id="code" type="text" name="code" value="{{ old('code', $department->code) }}" required maxlength="20" class="@error('code') has-error @enderror">
        <span class="hint">Court identifiant utilisé dans les tableaux, ex. RH, IT, PROD.</span>
        @error('code')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="manager_name">Responsable</label>
        <input id="manager_name" type="text" name="manager_name" value="{{ old('manager_name', $department->manager_name) }}" class="@error('manager_name') has-error @enderror">
        @error('manager_name')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label>Statut</label>
        <label class="checkbox" style="padding-top:8px">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $department->is_active))>
            Département actif
        </label>
    </div>
    <div class="field span-2">
        <label for="description">Description</label>
        <textarea id="description" name="description" class="@error('description') has-error @enderror">{{ old('description', $department->description) }}</textarea>
        @error('description')<span class="error">{{ $message }}</span>@enderror
    </div>
</div>
