
@extends('layouts.app')

@section('title', 'Product Import & Export')
@section('page_title', 'Product Import & Export')
@section('page_subtitle', 'Bulk product data management using Excel and CSV')

@section('content')

<style>
.import-export-page {
    padding: 20px;
}

.ie-header {
    background: linear-gradient(135deg,#1e293b,#334155);
    color: #fff;
    padding: 28px;
    border-radius: 20px;
    margin-bottom: 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,.15);
}

.ie-header h2 {
    font-weight: 700;
    margin-bottom: 8px;
}

.ie-header p {
    margin: 0;
    opacity: .85;
}

.ie-card {
    background: #fff;
    border-radius: 18px;
    padding: 25px;
    height: 100%;
    box-shadow: 0 8px 25px rgba(15,23,42,.08);
    border: 1px solid #e8edf5;
    transition: .3s;
}

.ie-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 30px rgba(15,23,42,.12);
}

.ie-card-icon {
    width: 58px;
    height: 58px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    margin-bottom: 18px;
    color: #fff;
}

.ie-upload {
    border: 2px dashed #cbd5e1;
    padding: 25px;
    border-radius: 14px;
    text-align: center;
    background: #f8fafc;
    margin: 18px 0;
}

.ie-upload input {
    width: 100%;
    margin-top: 15px;
}

.ie-btn {
    border-radius: 10px;
    padding: 11px 20px;
    font-weight: 600;
}

.ie-note {
    background: #f1f5f9;
    border-left: 4px solid #3b82f6;
    padding: 12px;
    border-radius: 8px;
    font-size: 13px;
    margin-top: 15px;
}

.ie-card h4 {
    font-weight: 700;
    margin-bottom: 10px;
}

.ie-card p {
    color: #64748b;
    font-size: 14px;
}

@media(max-width:767px) {
    .import-export-page {
        padding: 10px;
    }

    .ie-header {
        padding: 20px;
    }

    .ie-card {
        padding: 18px;
    }
}
</style>

<div class="import-export-page">

    {{-- HEADER --}}
    <div class="ie-header">
        <h2>
            <i class="fas fa-file-excel mr-2"></i>
            Product Import & Export
        </h2>
        <p>Manage bulk product records efficiently using Excel and CSV files.</p>
    </div>

    {{-- SUCCESS / ERROR MESSAGES --}}
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Import Validation Errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">

        {{-- IMPORT --}}
        <div class="col-lg-6 mb-4">
            <div class="ie-card">

                <div class="ie-card-icon" style="background:#16a34a;">
                    <i class="fas fa-file-import"></i>
                </div>

                <h4>Bulk Product Import</h4>
                <p>Upload Excel or CSV file to add multiple products.</p>

                <form action="{{ route('products.import') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="ie-upload">
                        <i class="fas fa-cloud-upload-alt fa-2x text-success"></i>
                        <h6 class="mt-2">Choose Product File</h6>
                        <small>Excel (.xlsx, .xls) or CSV (.csv)</small>

                        <input type="file"
                               name="file"
                               class="form-control"
                               accept=".xlsx,.xls,.csv"
                               required>
                    </div>

                    <button type="submit" class="btn btn-success ie-btn btn-block">
                        <i class="fas fa-upload mr-2"></i>
                        Import Products
                    </button>
                </form>
<a href="{{ route('products.import-template') }}"
   class="btn btn-outline-primary ie-btn btn-block mt-2">
    <i class="fas fa-download mr-2"></i>
    Download Sample Excel Template
</a>
                <div class="ie-note">
                    <i class="fas fa-info-circle text-primary mr-1"></i>
                    Excel first row must contain column headings.
                    Duplicate SKU records will be rejected.
                </div>

            </div>
        </div>

        {{-- EXPORT --}}
        <div class="col-lg-6 mb-4">
            <div class="ie-card">

                <div class="ie-card-icon" style="background:#2563eb;">
                    <i class="fas fa-file-export"></i>
                </div>

                <h4>Export Product Data</h4>
                <p>Download existing product records for reporting or backup.</p>

                <div class="mt-4">
                    <a href="{{ route('products.export.excel') }}"
                       class="btn btn-primary ie-btn btn-block mb-3">
                        <i class="fas fa-file-excel mr-2"></i>
                        Export Excel (.xlsx)
                    </a>

                    <a href="{{ route('products.export.csv') }}"
                       class="btn btn-outline-success ie-btn btn-block">
                        <i class="fas fa-file-csv mr-2"></i>
                        Export CSV (.csv)
                    </a>
                </div>

                <div class="ie-note">
                    <i class="fas fa-download text-primary mr-1"></i>
                    Export includes product name, SKU, brand, category,
                    HSN, GST, pricing and stock details.
                </div>

            </div>
        </div>

    </div>

    {{-- FORMAT GUIDE --}}
    <div class="ie-card mt-2">

        <h4>
            <i class="fas fa-table text-primary mr-2"></i>
            Import Excel Format
        </h4>

        <p>Use these exact column names in your Excel/CSV file.</p>

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-nowrap">
                <thead class="thead-dark">
                    <tr>
                        <th>product_name</th>
                        <th>sku</th>
                        <th>brand</th>
                        <th>category</th>
                        <th>hsn_code</th>
                        <th>gst_rate</th>
                        <th>mrp</th>
                        <th>unit</th>
                        <th>purchase_price</th>
                        <th>selling_price</th>
                        <th>stock_quantity</th>
                        <th>min_stock</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Asian Paints Royale</td>
                        <td>PAINT001</td>
                        <td>Asian Paints</td>
                        <td>Interior Paint</td>
                        <td>320910</td>
                        <td>18</td>
                        <td>1500</td>
                        <td>Litre</td>
                        <td>1100</td>
                        <td>1300</td>
                        <td>20</td>
                        <td>5</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
