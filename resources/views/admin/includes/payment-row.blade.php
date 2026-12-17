{{-- One editable row. $group: payment_methods|payment_policies, $index, $row, $fields: [name => [label, placeholder, colClass]] --}}
<div class="row g-2 align-items-end ma-repeat-row mb-2">
    <div class="col-md-3">
        <label class="form-label small">Icon</label>
        <select class="form-select" name="{{ $group }}[{{ $index }}][icon]">
            @foreach (\App\Models\Setting::PAYMENT_ICONS as $iconClass => $iconName)
                <option value="{{ $iconClass }}" @selected(($row['icon'] ?? '') === $iconClass)>{{ $iconName }}</option>
            @endforeach
        </select>
    </div>
    @foreach ($fields as $name => [$label, $placeholder, $col])
        <div class="{{ $col }}">
            <label class="form-label small">{{ $label }}</label>
            <input type="text" class="form-control" name="{{ $group }}[{{ $index }}][{{ $name }}]" value="{{ $row[$name] ?? '' }}" placeholder="{{ $placeholder }}">
        </div>
    @endforeach
    <div class="col-md-1 text-md-end">
        <button type="button" class="btn btn-outline-danger w-100 ma-repeat-remove" title="Remove this row" aria-label="Remove this row"><i class="fas fa-trash-alt"></i></button>
    </div>
</div>
