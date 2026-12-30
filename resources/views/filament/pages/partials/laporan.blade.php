<div style="display: grid; gap: 16px;">
    <div>
        <label style="font-size: .85rem; font-weight: 600;">Periode</label>
        <select
            wire:model.live="reportMonth"
            style="width: 100%; margin-top: 6px; padding: 10px 12px; border-radius: 12px; border: 1px solid #d5dfe0; background: #fff;"
        >
            @foreach ($months as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;">
        @foreach ($rows as [$label, $value, $unit])
            <div style="background: #f1f7f6; border-radius: 16px; padding: 12px 14px;">
                <div style="font-size: .75rem; color: #5b7274;">{{ $label }}</div>
                <div style="font-size: 1.5rem; font-weight: 800; line-height: 1.2;">
                    {{ $value }} <span style="font-size: .75rem; font-weight: 600; color: #5b7274;">{{ $unit }}</span>
                </div>
            </div>
        @endforeach
    </div>
</div>