
@extends('layouts.app')

@section('title', $reportTitle ?? 'Reports')
@section('page_title', $reportTitle ?? 'Reports')
@section('page_subtitle', $reportSubtitle ?? 'Business Reports & Analytics')

@section('content')

<style>
#reportPage {
    --primary: #075B83;
    --dark: #082F52;
    --light: #0B7894;
    --heading: #173B56;
    --muted: #71879A;
    --border: #DCE8F1;
    font-family: inherit;
}

/* =====================================
   REPORT HEADER
===================================== */
#reportPage .report-header {
    position: relative;
    isolation: isolate;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
    min-height: 125px;
    padding: 25px 28px;
    margin-bottom: 22px;
    overflow: hidden;
    border-radius: 20px;
    color: #fff;
    background: linear-gradient(
        115deg,
        #082F52 0%,
        #075B83 55%,
        #0B7894 100%
    );
    box-shadow: 0 12px 26px rgba(8,47,82,.17),
                inset 0 1px 0 rgba(255,255,255,.12);
}

#reportPage .report-header::before,
#reportPage .report-header::after {
    content: "";
    position: absolute;
    z-index: -1;
    pointer-events: none;
    border-radius: 50%;
}

#reportPage .report-header::before {
    width: 220px;
    height: 220px;
    top: -125px;
    right: 10%;
    background: rgba(255,255,255,.07);
}

#reportPage .report-header::after {
    width: 150px;
    height: 150px;
    right: -35px;
    bottom: -95px;
    border: 20px solid rgba(255,255,255,.08);
}

/* HEADER CONTENT */
#reportPage .report-header-content {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 16px;
    flex: 1 1 300px;
    min-width: 0;
}

#reportPage .report-icon-box {
    width: 55px;
    height: 55px;
    flex: 0 0 55px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 16px;
    color: #fff;
    background: rgba(255,255,255,.14);
    box-shadow: 0 7px 16px rgba(0,0,0,.10),
                inset 0 1px 0 rgba(255,255,255,.2);
    font-size: 22px;
}

#reportPage .report-header-text {
    min-width: 0;
}

#reportPage .report-header h4 {
    margin: 0 0 6px;
    color: #fff;
    font-size: 22px;
    font-weight: 800;
    line-height: 1.3;
    overflow-wrap: anywhere;
}

#reportPage .report-header p {
    margin: 0;
    color: rgba(255,255,255,.82);
    font-size: 12px;
    line-height: 1.5;
}

/* =====================================
   HEADER BUTTONS
===================================== */
#reportPage .report-actions {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex: 0 0 auto;
    flex-wrap: wrap;
    gap: 9px;
}

#reportPage .report-actions .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 40px;
    padding: 9px 15px;
    border: 1px solid rgba(255,255,255,.35);
    border-radius: 10px;
    font-size: 11px;
    font-weight: 800;
    line-height: 1.3;
    white-space: nowrap;
    text-decoration: none;
    box-shadow: 0 4px 10px rgba(0,0,0,.09);
    transition: all .2s ease;
}

#reportPage .report-actions .btn-light {
    color: #075B83;
    background: #fff;
}

#reportPage .report-actions .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 15px rgba(0,0,0,.15);
}

#reportPage .report-actions .btn i {
    margin-right: 5px;
}

/* =====================================
   FILTER CARD
===================================== */
#reportPage .filter-card {
    position: relative;
    padding: 21px;
    margin-bottom: 22px;
    border: 1px solid var(--border);
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 8px 22px rgba(8,47,82,.055),
                0 2px 5px rgba(15,23,42,.02);
}

#reportPage .filter-card label {
    display: block;
    margin-bottom: 7px;
    color: var(--heading);
    font-size: 11px;
    font-weight: 800;
}

#reportPage .filter-card .form-control {
    height: 43px;
    border: 1px solid #DCE8F1;
    border-radius: 10px;
    color: #294B64;
    background: #F8FBFE;
    font-size: 12px;
    box-shadow: none;
    transition: all .2s ease;
}

#reportPage .filter-card .form-control:focus {
    border-color: #3D91C2;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(22,119,242,.10);
}

#reportPage .filter-card .btn-primary {
    height: 43px;
    border: 0;
    border-radius: 10px;
    color: #fff;
    background: linear-gradient(135deg,#1677F2,#075BBA);
    font-size: 12px;
    font-weight: 800;
    box-shadow: 0 5px 12px rgba(22,119,242,.20);
    transition: all .2s ease;
}

#reportPage .filter-card .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 17px rgba(22,119,242,.25);
}

/* =====================================
   SUMMARY SECTION
===================================== */
#reportPage .summary-section {
    position: relative;
    margin-bottom: 5px;
}

/* =====================================
   TABLE CARD
===================================== */
#reportPage .table-card {
    position: relative;
    overflow: hidden;
    margin-bottom: 22px;
    border: 1px solid var(--border);
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 8px 22px rgba(8,47,82,.055),
                0 2px 5px rgba(15,23,42,.02);
}

#reportPage .table-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 19px 22px;
    border-bottom: 1px solid #E7EFF5;
    background: linear-gradient(120deg,#fff 0%,#F4F9FD 100%);
}

#reportPage .table-heading h5 {
    margin: 0;
    color: #082F52;
    font-size: 15px;
    font-weight: 800;
}

#reportPage .table-heading h5 i {
    color: #075B83;
}

#reportPage .table-responsive {
    width: 100%;
}

#reportPage table {
    width: 100%;
    min-width: 700px;
    margin: 0;
}

#reportPage table thead th {
    padding: 14px;
    border-top: 0;
    border-bottom: 1px solid #D5E5F0;
    color: #075B83;
    background: #EAF3FA;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .45px;
    white-space: nowrap;
}

#reportPage table tbody td {
    padding: 13px 14px;
    border-top: 1px solid #EDF2F6;
    color: #536C7E;
    font-size: 12px;
    vertical-align: middle;
}

#reportPage table tbody tr:hover {
    background: #F5FAFE;
}

/* EMPTY STATE */
#reportPage .empty-state {
    padding: 45px 15px;
    text-align: center;
    color: var(--muted);
}

#reportPage .empty-state i {
    margin-bottom: 12px;
    color: #B8CDDC;
    font-size: 35px;
}

/* PAGINATION */
#reportPage .pagination {
    margin: 0;
}

#reportPage .pagination .page-link {
    border-color: #DCE8F1;
    border-radius: 8px;
    color: #075B83;
    font-size: 11px;
}

#reportPage .pagination .page-item.active .page-link {
    border-color: #1677F2;
    color: #fff;
    background: #1677F2;
}

#reportPage .badge {
    padding: 6px 9px;
    border-radius: 8px;
    font-size: 10px;
}

/* =====================================
   RESPONSIVE
===================================== */
@media(max-width:991.98px) {
    #reportPage .report-header {
        align-items: flex-start;
    }

    #reportPage .report-header-content {
        flex-basis: 100%;
    }

    #reportPage .report-actions {
        width: 100%;
        justify-content: flex-start;
    }
}

@media(max-width:767.98px) {
    #reportPage .report-header {
        padding: 20px;
        gap: 17px;
    }

    #reportPage .report-header-content {
        gap: 12px;
    }

    #reportPage .report-icon-box {
        width: 46px;
        height: 46px;
        flex-basis: 46px;
        border-radius: 13px;
        font-size: 19px;
    }

    #reportPage .report-header h4 {
        font-size: 19px;
    }

    #reportPage .report-actions {
        gap: 8px;
    }

    #reportPage .report-actions .btn {
        min-height: 37px;
        padding: 8px 11px;
        font-size: 10px;
    }

    #reportPage .filter-card {
        padding: 16px;
    }

    #reportPage .table-heading {
        padding: 16px;
    }
}

@media(max-width:380px) {
    #reportPage .report-actions .btn {
        padding: 8px;
        font-size: 9px;
    }
}

@media(prefers-reduced-motion:reduce) {
    #reportPage .report-actions .btn,
    #reportPage .filter-card .btn-primary {
        transition: none;
    }
}
</style>

<div id="reportPage">

    {{-- =====================================
         REPORT HEADER
    ====================================== --}}
    <div class="report-header">

        {{-- LEFT: REPORT TITLE --}}
        <div class="report-header-content">

            <div class="report-icon-box">
                <i class="{{ $reportIcon ?? 'fas fa-chart-bar' }}"></i>
            </div>

            <div class="report-header-text">

                <h4>
                    {{ $reportTitle ?? 'Report' }}
                </h4>

                <p>
                    {{ $reportSubtitle ?? 'Business Reports & Analytics' }}
                </p>

            </div>

        </div>

        {{-- RIGHT: BACK AND EXPORT BUTTONS --}}
        <div class="report-actions">

            <a href="{{ route('reports.index') }}"
               class="btn btn-light">
                <i class="fas fa-arrow-left"></i>
                Back to Reports
            </a>

            @yield('export_buttons')

        </div>

    </div>

    {{-- =====================================
         SUMMARY CARDS
    ====================================== --}}
    <div class="summary-section">
        @yield('summary')
    </div>

    {{-- =====================================
         DATE FILTER
    ====================================== --}}
    <div class="filter-card">

        <form method="GET" action="{{ url()->current() }}">

            <div class="row align-items-end">

                <div class="col-md-4 mb-3 mb-md-0">

                    <label>From Date</label>

                    <input type="date"
                           name="from_date"
                           class="form-control"
                           value="{{ $fromDate ?? '' }}">

                </div>

                <div class="col-md-4 mb-3 mb-md-0">

                    <label>To Date</label>

                    <input type="date"
                           name="to_date"
                           class="form-control"
                           value="{{ $toDate ?? '' }}">

                </div>

                <div class="col-md-4">

                    <button type="submit"
                            class="btn btn-primary btn-block">

                        <i class="fas fa-filter mr-1"></i>
                        Apply Filter

                    </button>

                </div>

            </div>

        </form>

    </div>

    {{-- =====================================
         REPORT TABLE
    ====================================== --}}
    <div class="table-card">

        <div class="table-heading">

            <h5>
                <i class="fas fa-list mr-2"></i>
                @yield('table_title', 'Report Details')
            </h5>

            <span class="text-muted" style="font-size:11px;">
                {{ $fromDate ?? '' }} to {{ $toDate ?? '' }}
            </span>

        </div>

        @yield('table_content')

    </div>

</div>

@endsection
