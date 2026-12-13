<div class="mb-3">
    <label for="skillName{{ $skill?->id ?? 'new' }}" class="form-label">Nama Skill (English)</label>
    <input type="text" name="name" id="skillName{{ $skill?->id ?? 'new' }}" class="form-control" value="{{ old('name', $skill?->name) }}" placeholder="Contoh: Laravel atau Communication" maxlength="100" required>
</div>
<div class="mb-3">
    <label for="skillNameId{{ $skill?->id ?? 'new' }}" class="form-label">Nama Skill (Indonesia - Opsional)</label>
    <input type="text" name="name_id" id="skillNameId{{ $skill?->id ?? 'new' }}" class="form-control" value="{{ old('name_id', $skill?->name_id) }}" placeholder="Contoh: Komunikasi (kosongkan jika sama)" maxlength="100">
</div>
<div>
    <label for="skillType{{ $skill?->id ?? 'new' }}" class="form-label">Tipe Skill</label>
    <select name="type" id="skillType{{ $skill?->id ?? 'new' }}" class="form-select" required>
        <option value="soft" @selected(old('type', $skill?->type) === 'soft')>Soft Skill</option>
        <option value="hard" @selected(old('type', $skill?->type ?? 'hard') === 'hard')>Technical Skill</option>
    </select>
</div>
