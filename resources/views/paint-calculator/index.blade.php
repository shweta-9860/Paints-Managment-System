@extends('layouts.app')

@section('title', 'Paint Calculator')
@section('page_title', 'Paint Calculator')
@section('page_subtitle', 'Smart paint quantity estimation and pack suggestions')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
.paint-calculator {
    --pc-ink: #13112b;
    --pc-muted: #5c647d;
    --pc-cyan: #06b6d4;
    --pc-violet: #7c3aed;
    --pc-magenta: #ec4899;
    --pc-emerald: #10b981;
    --pc-cobalt: #2563eb;
    --pc-border: #dde4ff;

    padding: 14px 5px 30px;
    color: var(--pc-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.paint-calculator * {
    box-sizing: border-box;
}

/* =====================================
   3D TACTILE STUDIO HERO
===================================== */

.paint-calculator .calculator-hero {
    position: relative;
    overflow: hidden;
    padding: 27px 30px;
    border-radius: 24px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.paint-calculator .calculator-hero:before {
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

.paint-calculator .calculator-hero:after {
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

.paint-calculator .hero-content {
    position: relative;
    z-index: 2;
}

.paint-calculator .hero-eyebrow {
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 8px;
    text-transform: uppercase;
}

.paint-calculator .hero-icon {
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 15px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    color: #fff;
    font-size: 20px;
    box-shadow:
        0 10px 20px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.paint-calculator .hero-title {
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    color: #fff;
    margin-bottom: 6px;
    letter-spacing: -0.35px;
}

.paint-calculator .hero-subtitle {
    font-size: 12.5px;
    color: #cbd5e1;
    margin: 0;
}

/* =====================================
   COMMON 3D CARDS
===================================== */

.paint-calculator .calculator-card {
    position: relative;
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    transition: box-shadow 0.24s ease;
}

.paint-calculator .calculator-card:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.paint-calculator .section-heading {
    font-family: 'Manrope', sans-serif;
    font-size: 16px;
    font-weight: 800;
    color: var(--pc-ink);
}

.paint-calculator .section-heading i {
    color: var(--pc-violet);
}

.paint-calculator .section-description {
    font-size: 11.5px;
    font-weight: 500;
    color: var(--pc-muted);
}

/* =====================================
   FORM FIELDS
===================================== */

.paint-calculator .input-label {
    display: block;
    font-size: 11.5px;
    font-weight: 800;
    color: var(--pc-ink);
    margin-bottom: 7px;
}

.paint-calculator .input-group-custom {
    position: relative;
}

.paint-calculator .input-group-custom i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--pc-violet);
    z-index: 2;
    font-size: 13px;
}

.paint-calculator .input-group-custom input {
    height: 43px;
    padding-left: 40px;
    border: 1px solid var(--pc-border);
    border-radius: 12px;
    background: #fff;
    color: var(--pc-ink);
    font-size: 12.5px;
    font-weight: 600;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.paint-calculator .input-group-custom input:hover {
    border-color: #c7d2fe;
}

.paint-calculator .input-group-custom input:focus {
    border-color: var(--pc-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.paint-calculator .input-group-custom input::placeholder {
    color: #94a3b8;
    font-weight: 500;
}

/* =====================================
   BUTTONS
===================================== */

.paint-calculator .calculate-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 13px;
    padding: 10px 20px;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    color: #fff !important;
    font-size: 12px;
    font-weight: 800;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    transition: all 0.22s ease;
}

.paint-calculator .calculate-btn:hover,
.paint-calculator .calculate-btn:focus {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.paint-calculator .reset-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    border: 1px solid var(--pc-border);
    border-radius: 13px;
    padding: 10px 18px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--pc-ink) !important;
    font-size: 12px;
    font-weight: 800;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.22s ease;
}

.paint-calculator .reset-btn:hover {
    background: #eef2ff;
    color: var(--pc-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

/* =====================================
   RESULT PANEL
===================================== */

.paint-calculator .result-panel {
    position: relative;
    overflow: hidden;
    padding: 22px 26px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 22px;
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
}

.paint-calculator .result-panel:after {
    content: "";
    position: absolute;
    width: 200px;
    height: 200px;
    right: -50px;
    top: -90px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.18), transparent 70%);
    pointer-events: none;
}

.paint-calculator .result-icon {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 18px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    font-size: 25px;
    box-shadow:
        0 10px 20px -6px rgba(124, 58, 237, 0.52),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.paint-calculator .result-label {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.75px;
    color: var(--pc-muted);
    text-transform: uppercase;
}

.paint-calculator .result-number {
    font-family: 'Manrope', sans-serif;
    font-size: 32px;
    font-weight: 800;
    color: var(--pc-ink);
    letter-spacing: -0.6px;
}

/* =====================================
   PACK SUGGESTION CARDS
===================================== */

.paint-calculator .pack-card {
    height: 100%;
    overflow: hidden;
    border: 1px solid var(--pc-border);
    border-radius: 20px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    box-shadow:
        0 12px 24px -10px rgba(30, 27, 75, 0.12),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease;
}

.paint-calculator .pack-card:hover {
    transform: translateY(-5px);
    border-color: #c7d2fe;
    box-shadow:
        0 20px 34px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.paint-calculator .pack-card-header {
    min-height: 46px;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    color: #fff;
}

.paint-calculator .pack-card-header strong {
    font-family: 'Manrope', sans-serif;
    font-size: 12.5px;
    font-weight: 800;
}

.paint-calculator .recommended-badge {
    padding: 4px 9px;
    border-radius: 20px;
    background: #d1fae5;
    color: #065f46;
    font-size: 9px;
    font-weight: 800;
}

.paint-calculator .pack-card-body {
    padding: 15px 12px 12px;
}

.paint-calculator .pack-main {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    min-height: 70px;
}

.paint-calculator .pack-can-icon {
    width: 50px;
    height: 50px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 15px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    font-size: 22px;
    box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.45);
}

.paint-calculator .pack-count {
    font-family: 'Manrope', sans-serif;
    font-size: 22px;
    font-weight: 800;
    color: var(--pc-ink);
    line-height: 1.2;
}

.paint-calculator .pack-count-label {
    margin-top: 3px;
    font-size: 10px;
    font-weight: 600;
    color: var(--pc-muted);
}

.paint-calculator .pack-details {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px solid #eef2ff;
}

.paint-calculator .pack-detail {
    text-align: center;
    padding: 0 5px;
    border-right: 1px solid #eef2ff;
}

.paint-calculator .pack-detail:last-child {
    border-right: 0;
}

.paint-calculator .pack-detail i {
    display: block;
    margin-bottom: 6px;
    color: var(--pc-violet);
    font-size: 15px;
}

.paint-calculator .pack-detail strong {
    display: block;
    font-size: 11px;
    font-weight: 800;
    color: var(--pc-ink);
}

.paint-calculator .pack-detail span {
    display: block;
    margin-top: 2px;
    font-size: 9.5px;
    font-weight: 600;
    color: var(--pc-muted);
}

.paint-calculator .pack-combination {
    margin-top: 12px;
    padding: 9px 8px;
    border: 1px solid #ddd6fe;
    border-radius: 10px;
    background: #f5f7ff;
    color: var(--pc-violet);
    text-align: center;
    font-size: 10.5px;
    font-weight: 800;
}

/* =====================================
   INFO NOTE
===================================== */

.paint-calculator .info-note {
    padding: 13px 15px;
    border: 1px solid var(--pc-border);
    border-left: 4px solid var(--pc-violet);
    border-radius: 14px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--pc-muted);
    font-size: 11.5px;
    font-weight: 500;
}

.paint-calculator .info-note i {
    color: var(--pc-violet);
}

/* =====================================
   RESPONSIVE
===================================== */

@media(max-width: 767px) {
    .paint-calculator {
        padding: 10px 0 25px;
    }

    .paint-calculator .calculator-hero {
        padding: 21px 18px;
        border-radius: 20px;
    }

    .paint-calculator .hero-title {
        font-size: 20px;
    }

    .paint-calculator .hero-icon {
        width: 44px;
        height: 44px;
        font-size: 18px;
    }

    .paint-calculator .result-panel {
        padding: 18px;
        border-radius: 20px;
    }

    .paint-calculator .result-number {
        font-size: 26px;
    }

    .paint-calculator .result-icon {
        width: 50px;
        height: 50px;
        font-size: 22px;
    }

    .paint-calculator .pack-card {
        border-radius: 18px;
    }

    .paint-calculator .pack-main {
        gap: 8px;
    }

    .paint-calculator .pack-can-icon {
        width: 44px;
        height: 44px;
        font-size: 19px;
    }

    .paint-calculator .pack-count {
        font-size: 20px;
    }

    .paint-calculator .calculator-card {
        border-radius: 20px;
    }

    .paint-calculator .calculator-card .card-body {
        padding: 18px !important;
    }
}
</style>

<div class="paint-calculator">

    {{-- HERO --}}
    <div class="calculator-hero mb-4">
        <div class="hero-content d-flex align-items-center">

            <div class="hero-icon mr-3">
                <i class="bi bi-paint-bucket"></i>
            </div>

            <div>
                <div class="hero-eyebrow">
                    <i class="bi bi-calculator mr-1"></i>
                    ESTIMATION STUDIO
                </div>
                <h3 class="hero-title">Smart Paint Calculator</h3>
                <p class="hero-subtitle">
                    Calculate paint requirements and find suitable pack combinations.
                </p>
            </div>

        </div>
    </div>

    {{-- CALCULATOR FORM --}}
    <div class="calculator-card mb-4">

        <div class="card-body p-4">

            <div class="mb-4">
                <h5 class="section-heading mb-1">
                    <i class="bi bi-calculator mr-2"></i>
                    Paint Quantity Estimation
                </h5>

                <p class="section-description mb-0">
                    Enter your painting details to calculate the required paint.
                </p>
            </div>

            <form id="paintCalculatorForm">

                <div class="row">

                    <div class="col-lg-4 col-md-6 mb-3">
                        <label class="input-label">Area (Square Feet)</label>

                        <div class="input-group-custom">
                            <i class="bi bi-rulers"></i>

                            <input type="number"
                                   id="area"
                                   class="form-control"
                                   min="0.01"
                                   step="0.01"
                                   placeholder="Enter total area"
                                   required>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 mb-3">
                        <label class="input-label">Number of Coats</label>

                        <div class="input-group-custom">
                            <i class="bi bi-layers"></i>

                            <input type="number"
                                   id="coats"
                                   class="form-control"
                                   min="1"
                                   step="1"
                                   value="2"
                                   required>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 mb-3">
                        <label class="input-label">Coverage per Litre (Sq.Ft.)</label>

                        <div class="input-group-custom">
                            <i class="bi bi-droplet-half"></i>

                            <input type="number"
                                   id="coverage"
                                   class="form-control"
                                   min="0.01"
                                   step="0.01"
                                   value="100"
                                   required>
                        </div>
                    </div>

                </div>

                <div class="d-flex flex-wrap mt-2">

                    <button type="submit"
                            class="btn calculate-btn mr-2 mb-2">

                        <i class="bi bi-calculator mr-2"></i>
                        Calculate Paint

                    </button>

                    <button type="reset"
                            id="resetCalculator"
                            class="btn reset-btn mb-2">

                        <i class="bi bi-arrow-counterclockwise mr-2"></i>
                        Reset

                    </button>

                </div>

            </form>

        </div>
    </div>

    {{-- RESULT --}}
    <div id="resultSection" style="display:none;">

        <div class="result-panel mb-4">

            <div class="row align-items-center" style="position:relative; z-index:2;">

                <div class="col-md-2 col-3 text-center">

                    <div class="result-icon mx-auto">
                        <i class="bi bi-paint-bucket"></i>
                    </div>

                </div>

                <div class="col-md-10 col-9">

                    <div class="result-label mb-1">
                        TOTAL REQUIRED PAINT
                    </div>

                    <div class="result-number" id="requiredPaint">
                        0.00 Litres
                    </div>

                    <small class="text-muted font-weight-bold">
                        Based on entered area, coats and coverage
                    </small>

                </div>

            </div>

        </div>

        {{-- PACK CARDS --}}
        <div class="calculator-card">

            <div class="card-body p-4">

                <div class="mb-4">

                    <h5 class="section-heading mb-1">
                        <i class="bi bi-box-seam mr-2"></i>
                        Suggested Pack Combinations
                    </h5>

                    <p class="section-description mb-0">
                        Best pack combination for your required quantity.
                    </p>

                </div>

                <div id="packSuggestions" class="row"></div>

                <div class="info-note mt-3">

                    <i class="bi bi-info-circle-fill mr-2"></i>

                    Pack suggestions currently use standard 20L, 10L, 4L and 1L sizes.
                    Actual product availability and pricing can be connected later.

                </div>

            </div>
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('paintCalculatorForm');
    const resultSection = document.getElementById('resultSection');
    const packSuggestions = document.getElementById('packSuggestions');

    if (!form || !resultSection || !packSuggestions) {
        return;
    }

    form.addEventListener('submit', function(e) {

        e.preventDefault();

        const area = parseFloat(document.getElementById('area').value);
        const coats = parseInt(document.getElementById('coats').value);
        const coverage = parseFloat(document.getElementById('coverage').value);

        if (
            !Number.isFinite(area) || area <= 0 ||
            !Number.isFinite(coats) || coats <= 0 ||
            !Number.isFinite(coverage) || coverage <= 0
        ) {
            alert('Please enter valid values.');
            return;
        }

        const required = (area * coats) / coverage;

        document.getElementById('requiredPaint').textContent =
            required.toFixed(2) + ' Litres';

        const packs = [20, 10, 4, 1];

        let remaining = Math.ceil(required);
        let html = '';

        packs.forEach((size, index) => {

            const count = Math.floor(remaining / size);

            if (count > 0) {

                const totalQuantity = count * size;

                remaining -= totalQuantity;

                const recommended = index === 0;

                html += `
                    <div class="col-xl-3 col-md-6 col-12 mb-3">

                        <div class="pack-card">

                            <div class="pack-card-header">

                                <strong>${size} L Pack</strong>

                                ${recommended ? `
                                    <span class="recommended-badge">
                                        <i class="bi bi-check-circle-fill mr-1"></i>
                                        Recommended
                                    </span>
                                ` : ''}

                            </div>

                            <div class="pack-card-body">

                                <div class="pack-main">

                                    <div class="pack-can-icon">
                                        <i class="bi bi-paint-bucket"></i>
                                    </div>

                                    <div>

                                        <div class="pack-count">
                                            ${count} ${count === 1 ? 'Can' : 'Cans'}
                                        </div>

                                        <div class="pack-count-label">
                                            Number of Paint Buckets
                                        </div>

                                    </div>

                                </div>

                                <div class="pack-details">

                                    <div class="pack-detail">

                                        <i class="bi bi-box"></i>

                                        <strong>${size} Litres</strong>

                                        <span>Pack Size</span>

                                    </div>

                                    <div class="pack-detail">

                                        <i class="bi bi-droplet-half"></i>

                                        <strong>${totalQuantity} Litres</strong>

                                        <span>Total Quantity</span>

                                    </div>

                                    <div class="pack-detail">

                                        <i class="bi bi-layers"></i>

                                        <strong>${remaining} Litres</strong>

                                        <span>Remaining Paint</span>

                                    </div>

                                </div>

                                <div class="pack-combination">
                                    Pack Combination: ${count} × ${size} L
                                </div>

                            </div>

                        </div>

                    </div>
                `;
            }

        });

        packSuggestions.innerHTML = html;

        resultSection.style.display = 'block';

        resultSection.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });

    });

    document.getElementById('resetCalculator').addEventListener('click', function() {

        resultSection.style.display = 'none';

        packSuggestions.innerHTML = '';

    });

});
</script>
@endpush
