@extends('layouts.app')

@section('title', 'Create Colour Shade')
@section('page_title', 'Create Colour Shade')
@section('page_subtitle', 'Build and preview your custom paint shade')

@section('content')

<style>
.shade-builder {
    --shade-ink: #13112b;
    --shade-muted: #5c647d;
    --shade-cyan: #06b6d4;
    --shade-violet: #7c3aed;
    --shade-magenta: #ec4899;
    --shade-emerald: #10b981;
    --shade-cobalt: #2563eb;
    --shade-border: #dde4ff;

    padding: 14px 5px 30px;
    color: var(--shade-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.shade-builder * {
    box-sizing: border-box;
}

/* 3D TACTILE STUDIO HERO BANNER */
.shade-builder .shade-hero {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 24px;
    padding: 27px 30px;
    margin-bottom: 24px;
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.shade-builder .shade-hero::before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
    right: 115px;
    top: -120px;
    pointer-events: none;
}

.shade-builder .shade-hero::after {
    content: "";
    position: absolute;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
    right: -35px;
    bottom: -100px;
    pointer-events: none;
}

.shade-builder .shade-hero-content {
    position: relative;
    z-index: 2;
}

.shade-builder .shade-eyebrow {
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 8px;
    text-transform: uppercase;
}

.shade-builder .shade-hero-icon {
    width: 44px;
    height: 44px;
    min-width: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    color: #ffffff;
    font-size: 17px;
    margin-right: 14px;
    box-shadow:
        0 10px 20px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.shade-builder .shade-hero h3 {
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    color: #ffffff;
    margin: 0 0 6px;
    letter-spacing: -0.35px;
}

.shade-builder .shade-hero p {
    color: #cbd5e1;
    margin: 0;
    font-size: 12.5px;
}

/* FORM LAYOUT */
.shade-builder .shade-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.5fr) minmax(290px, 0.85fr);
    gap: 22px;
    align-items: start;
}

/* 3D TACTILE PANELS */
.shade-builder .shade-panel {
    position: relative;
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    padding: 24px;
    margin-bottom: 22px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease;
}

.shade-builder .shade-panel:last-child {
    margin-bottom: 0;
}

.shade-builder .shade-panel:hover {
    transform: translateY(-3px);
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.shade-builder .shade-panel h5 {
    font-family: 'Manrope', sans-serif;
    display: flex;
    align-items: center;
    font-size: 16px;
    font-weight: 800;
    color: var(--shade-ink);
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--shade-border);
}

.shade-builder .shade-panel h5 i {
    width: 38px;
    height: 38px;
    min-width: 38px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #ffffff;
    font-size: 14px;
    margin-right: 12px;
    box-shadow:
        0 8px 16px -6px rgba(124, 58, 237, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* LABELS */
.shade-builder .shade-label {
    display: block;
    font-size: 11.5px;
    font-weight: 800;
    color: var(--shade-ink);
    margin-bottom: 7px;
}

.shade-builder .shade-label .required {
    color: var(--shade-magenta);
    font-weight: 800;
}

/* INPUTS */
.shade-builder .shade-input {
    width: 100%;
    min-height: 43px;
    border: 1px solid var(--shade-border) !important;
    border-radius: 12px !important;
    background: #ffffff !important;
    color: var(--shade-ink);
    padding: 10px 13px;
    font-size: 12.5px;
    font-weight: 600;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03) !important;
    transition: all 0.2s ease;
}

.shade-builder .shade-input:hover {
    border-color: #c7d2fe !important;
}

.shade-builder .shade-input:focus {
    border-color: var(--shade-violet) !important;
    background: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14) !important;
    outline: none;
}

.shade-builder .shade-input::placeholder {
    color: #94a3b8;
    font-size: 12px;
    font-weight: 500;
}

.shade-builder textarea.shade-input {
    min-height: 92px;
    resize: vertical;
}

.shade-builder select.shade-input {
    cursor: pointer;
}

.shade-builder .shade-help {
    display: block;
    color: var(--shade-muted);
    font-size: 11px;
    font-weight: 500;
    margin-top: 6px;
}

.shade-builder .shade-error {
    color: #be185d;
    font-size: 11px;
    font-weight: 700;
    margin-top: 5px;
}

/* LIVE PREVIEW */
.shade-builder .shade-preview {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid var(--shade-border);
    border-radius: 18px;
    padding: 15px;
    box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.08);
}

.shade-builder .shade-swatch {
    height: 210px;
    border-radius: 14px;
    background: #7c3aed;
    border: 4px solid #ffffff;
    box-shadow:
        0 10px 22px -6px rgba(30, 27, 75, 0.22),
        0 0 0 1px var(--shade-border);
    transition: background-color 0.22s ease;
}

.shade-builder .shade-preview-label {
    color: var(--shade-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.7px;
    text-transform: uppercase;
}

.shade-builder .shade-preview-name {
    font-family: 'Manrope', sans-serif;
    font-size: 18px;
    font-weight: 800;
    color: var(--shade-ink);
    margin-top: 6px;
    margin-bottom: 9px;
    word-break: break-word;
}

.shade-builder .shade-code {
    display: inline-block;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    color: var(--shade-violet);
    font-weight: 800;
    letter-spacing: 0.8px;
    padding: 6px 12px;
    border-radius: 9px;
    font-size: 11.5px;
}

/* COLOR PICKER */
.shade-builder .shade-color-row {
    display: flex;
    align-items: center;
    gap: 12px;
}

.shade-builder .shade-color-picker {
    width: 60px;
    min-width: 60px;
    height: 43px;
    padding: 3px;
    border: 1px solid var(--shade-border);
    border-radius: 12px;
    background: #ffffff;
    cursor: pointer;
    box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.12);
}

.shade-builder .shade-color-picker:focus {
    outline: none;
    border-color: var(--shade-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
}

/* DIVIDER */
.shade-builder .shade-divider {
    border-top: 1px solid var(--shade-border);
    margin: 20px 0;
}

/* LIVE BADGE */
.shade-builder .shade-live-badge {
    display: inline-flex;
    align-items: center;
    background: #d1fae5;
    color: #065f46;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    padding: 5px 11px;
}

/* INFO BOX */
.shade-builder .shade-info {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid var(--shade-border);
    border-left: 4px solid var(--shade-violet);
    border-radius: 14px;
    padding: 13px 15px;
    color: var(--shade-muted);
    font-size: 11.5px;
    font-weight: 500;
    line-height: 1.6;
}

.shade-builder .shade-info i {
    color: var(--shade-violet);
}

/* ACTION BUTTONS */
.shade-builder .shade-actions {
    display: flex;
    flex-direction: column;
    gap: 11px;
    margin-top: 18px;
}

.shade-builder .shade-save {
    width: 100%;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 13px;
    padding: 12px 18px;
    min-height: 44px;
    font-size: 12px;
    font-weight: 800;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    transition: all 0.22s ease;
    cursor: pointer;
}

.shade-builder .shade-save:hover {
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.shade-builder .shade-save:active {
    transform: translateY(1px);
}

.shade-builder .shade-cancel {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    min-height: 42px;
    text-align: center;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--shade-ink) !important;
    border: 1px solid var(--shade-border);
    border-radius: 13px;
    padding: 11px 18px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.22s ease;
}

.shade-builder .shade-cancel:hover {
    color: var(--shade-violet) !important;
    background: #eef2ff;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

/* ALERTS */
.shade-builder .alert {
    border-radius: 14px;
    background: #fce7f3;
    color: #be185d;
    border: 1px solid #fbcfe8;
    border-left: 4px solid var(--shade-magenta);
    box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
    font-size: 12.5px;
    font-weight: 600;
}

/* RESPONSIVE */
@media(max-width: 767px) {
    .shade-builder {
        padding: 10px 0 25px;
    }

    .shade-builder .shade-layout {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .shade-builder .shade-panel {
        padding: 18px 16px;
        border-radius: 20px;
    }

    .shade-builder .shade-hero {
        padding: 21px 18px;
        border-radius: 20px;
    }

    .shade-builder .shade-hero h3 {
        font-size: 20px;
    }

    .shade-builder .shade-swatch {
        height: 180px;
    }
}
</style>

<div class="shade-builder">

    {{-- 3D TACTILE STUDIO HERO BANNER --}}
    <div class="shade-hero">
        <div class="shade-hero-content d-flex align-items-center">

            <div class="shade-hero-icon">
                <i class="fas fa-palette"></i>
            </div>

            <div>
                <div class="shade-eyebrow">
                    <i class="fas fa-layer-group mr-1"></i>
                    COLOUR SHADE STUDIO
                </div>
                <h3>Shade Studio</h3>
                <p>Create a custom shade, select its colour and preview it instantly.</p>
            </div>

        </div>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <strong>
                <i class="fas fa-exclamation-circle mr-1"></i>
                Please correct the following errors:
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('colour-shades.store') }}" method="POST">
        @csrf

        <div class="shade-layout">

            {{-- LEFT SIDE --}}
            <div>

                {{-- SHADE IDENTITY --}}
                <div class="shade-panel">

                    <h5>
                        <i class="fas fa-sliders-h"></i>
                        Shade Identity
                    </h5>

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label class="shade-label">
                                Shade Code <span class="required">*</span>
                            </label>

                            <input type="text"
                                   name="shade_code"
                                   class="form-control shade-input"
                                   value="{{ old('shade_code') }}"
                                   placeholder="Example: BLU-001"
                                   required>

                            @error('shade_code')
                                <div class="shade-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label class="shade-label">
                                Shade Name <span class="required">*</span>
                            </label>

                            <input type="text"
                                   name="shade_name"
                                   id="shadeName"
                                   class="form-control shade-input"
                                   value="{{ old('shade_name') }}"
                                   placeholder="Example: Ocean Blue"
                                   required>

                            @error('shade_name')
                                <div class="shade-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="form-group mb-0">
                        <label class="shade-label">
                            Brand <span class="required">*</span>
                        </label>

                        <select name="brand_id"
                                class="form-control shade-input"
                                required>

                            <option value="">Select Brand</option>

                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}"
                                    {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->brand_name }}
                                </option>
                            @endforeach

                        </select>

                        @error('brand_id')
                            <div class="shade-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- PAINT CONFIGURATION --}}
                <div class="shade-panel">

                    <h5>
                        <i class="fas fa-fill-drip"></i>
                        Paint Configuration
                    </h5>

                    <div class="form-group">
                        <label class="shade-label">
                            Paint Finish <span class="required">*</span>
                        </label>

                        <select name="paint_finish_id"
                                class="form-control shade-input"
                                required>

                            <option value="">Select Paint Finish</option>

                            @foreach($finishes as $finish)
                                <option value="{{ $finish->id }}"
                                    {{ old('paint_finish_id') == $finish->id ? 'selected' : '' }}>
                                    {{ $finish->finish_name }}
                                </option>
                            @endforeach

                        </select>

                        @error('paint_finish_id')
                            <div class="shade-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="shade-label">Base Paint</label>

                        <input type="text"
                               name="base_paint"
                               class="form-control shade-input"
                               value="{{ old('base_paint') }}"
                               placeholder="Example: White Base / Medium Base">
                    </div>

                    <div class="form-group mb-0">
                        <label class="shade-label">Compatible Tinters</label>

                        <textarea name="compatible_tinters"
                                  class="form-control shade-input"
                                  rows="3"
                                  placeholder="Enter tinter names separated by commas">{{ old('compatible_tinters') }}</textarea>

                        <small class="shade-help">
                            Separate multiple tinter names with commas.
                        </small>

                        @error('compatible_tinters')
                            <div class="shade-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- ADDITIONAL INFORMATION --}}
                <div class="shade-panel">

                    <h5>
                        <i class="fas fa-align-left"></i>
                        Additional Information
                    </h5>

                    <div class="form-group mb-0">
                        <label class="shade-label">Description</label>

                        <textarea name="description"
                                  class="form-control shade-input"
                                  rows="4"
                                  placeholder="Write shade details...">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="shade-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

            </div>

            {{-- RIGHT SIDE --}}
            <div>

                {{-- LIVE COLOUR PREVIEW --}}
                <div class="shade-panel">

                    <h5>
                        <i class="fas fa-eye"></i>
                        Live Shade Preview
                    </h5>

                    <div class="shade-preview">

                        <div class="shade-swatch"
                             id="shadeSwatch">
                        </div>

                        <div class="mt-3">

                            <div class="shade-preview-label">
                                SELECTED SHADE
                            </div>

                            <h5 class="shade-preview-name"
                                id="previewName">
                                {{ old('shade_name', 'Your Shade Name') }}
                            </h5>

                            <div class="shade-code" id="previewCode">
                                {{ strtoupper(old('hex_color', '#7C3AED')) }}
                            </div>

                        </div>

                    </div>

                    <div class="mt-4">

                        <label class="shade-label">
                            Choose Shade Colour <span class="required">*</span>
                        </label>

                        <div class="shade-color-row">

                            <input type="color"
                                   id="hexPicker"
                                   class="shade-color-picker"
                                   value="{{ old('hex_color', '#7C3AED') }}">

                            <input type="text"
                                   name="hex_color"
                                   id="hexInput"
                                   class="form-control shade-input"
                                   value="{{ old('hex_color', '#7C3AED') }}"
                                   pattern="^#[0-9A-Fa-f]{6}$"
                                   maxlength="7"
                                   required>

                        </div>

                        @error('hex_color')
                            <div class="shade-error">{{ $message }}</div>
                        @enderror

                        <small class="shade-help">
                            Select a colour or enter a HEX code.
                        </small>

                    </div>

                    <div class="shade-divider"></div>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">
                            Preview Mode
                        </span>

                        <span class="shade-live-badge">
                            <i class="fas fa-circle mr-1"></i> LIVE
                        </span>
                    </div>

                </div>

                {{-- SAVE PANEL --}}
                <div class="shade-panel">

                    <h5>
                        <i class="fas fa-check-circle"></i>
                        Ready to Save?
                    </h5>

                    <p class="text-muted small">
                        Check your shade details and colour preview before saving.
                    </p>

                    <div class="shade-info">
                        <i class="fas fa-info-circle mr-1"></i>
                        Make sure the shade code, brand, finish and HEX colour are correct before creating the record.
                    </div>

                    <div class="shade-actions">

                        <button type="submit" class="shade-save">
                            <i class="fas fa-save mr-2"></i>
                            Save Colour Shade
                        </button>

                        <a href="{{ route('colour-shades.index') }}"
                           class="shade-cancel">
                            <i class="fas fa-times mr-2"></i>
                            Cancel
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const picker = document.getElementById('hexPicker');
    const hexInput = document.getElementById('hexInput');
    const swatch = document.getElementById('shadeSwatch');
    const previewCode = document.getElementById('previewCode');
    const nameInput = document.getElementById('shadeName');
    const previewName = document.getElementById('previewName');

    const colors = {
        'royal blue': '#4169E1',
        'sky blue': '#87CEEB',
        'navy blue': '#000080',
        'ocean blue': '#0077BE',
        'light blue': '#ADD8E6',
        'red': '#FF0000',
        'crimson': '#DC143C',
        'maroon': '#800000',
        'pink': '#FFC0CB',
        'hot pink': '#FF69B4',
        'orange': '#FFA500',
        'yellow': '#FFFF00',
        'gold': '#FFD700',
        'green': '#008000',
        'lime green': '#32CD32',
        'forest green': '#228B22',
        'mint green': '#98FF98',
        'purple': '#800080',
        'lavender': '#E6E6FA',
        'violet': '#EE82EE',
        'black': '#000000',
        'white': '#FFFFFF',
        'grey': '#808080',
        'gray': '#808080',
        'brown': '#A52A2A',
        'chocolate': '#D2691E',
        'cream': '#FFFDD0',
        'beige': '#F5F5DC',
        'coral': '#FF7F50',
        'teal': '#008080'
    };

    function updateColor(color) {

        if (!/^#[0-9A-Fa-f]{6}$/.test(color)) {
            return;
        }

        color = color.toUpperCase();

        hexInput.value = color;
        picker.value = color;
        swatch.style.backgroundColor = color;
        previewCode.textContent = color;
    }

    function updateName(name) {
        nameInput.value = name;
        previewName.textContent = name;
    }

    // SHADE NAME -> MATCHING COLOUR
    nameInput.addEventListener('input', function () {

        const name = nameInput.value.trim();

        previewName.textContent = name || 'Your Shade Name';

        const matchedColor = colors[name.toLowerCase()];

        if (matchedColor) {
            updateColor(matchedColor);
        }
    });

    // COLOUR PICKER -> CLOSEST SHADE NAME
    picker.addEventListener('input', function () {

        const selected = picker.value.toUpperCase();

        updateColor(selected);

        const hexToRgb = hex => [
            parseInt(hex.slice(1, 3), 16),
            parseInt(hex.slice(3, 5), 16),
            parseInt(hex.slice(5, 7), 16)
        ];

        const selectedRgb = hexToRgb(selected);

        let closestName = 'Custom Shade';
        let minDistance = Infinity;

        Object.entries(colors).forEach(([name, hex]) => {

            const rgb = hexToRgb(hex);

            const distance = Math.sqrt(
                Math.pow(selectedRgb[0] - rgb[0], 2) +
                Math.pow(selectedRgb[1] - rgb[1], 2) +
                Math.pow(selectedRgb[2] - rgb[2], 2)
            );

            if (distance < minDistance) {
                minDistance = distance;
                closestName = name;
            }
        });

        const formattedName = closestName.replace(
            /\b\w/g,
            character => character.toUpperCase()
        );

        updateName(formattedName);
    });

    // MANUAL HEX INPUT
    hexInput.addEventListener('input', function () {

        if (/^#[0-9A-Fa-f]{6}$/.test(hexInput.value)) {
            updateColor(hexInput.value);
        }
    });

    // INITIAL PREVIEW
    updateColor(hexInput.value || '#7C3AED');

    previewName.textContent =
        nameInput.value || 'Your Shade Name';

});
</script>

@endsection