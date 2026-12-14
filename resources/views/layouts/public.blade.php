
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Customer Quotation') - ZapPaintPro</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            margin: 0;
            background: #edf2f7;
            font-family: Arial, sans-serif;
        }

        .public-header {
            background: linear-gradient(110deg, #082F52, #075B83, #0B7894);
            color: #fff;
            padding: 16px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .public-brand {
            font-size: 21px;
            font-weight: 800;
        }

        .public-brand small {
            display: block;
            font-size: 10px;
            letter-spacing: 1.5px;
            opacity: .8;
        }

        .public-content {
            min-height: calc(100vh - 100px);
        }

        .public-footer {
            text-align: center;
            padding: 18px;
            color: #7890a4;
            font-size: 12px;
        }

        @media print {
            .public-header,
            .public-footer {
                display: none !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <header class="public-header">
        <div class="public-brand">
            <i class="fas fa-paint-roller mr-2"></i>
            ZapPaintPro
            <small>PAINTS · COLOURS · FINISHES</small>
        </div>

        <div style="font-size:12px;">
            Customer Quotation
        </div>
    </header>

    <main class="public-content">
        @yield('content')
    </main>

    <footer class="public-footer">
        © {{ date('Y') }} ZapPaintPro. All Rights Reserved.
    </footer>

    @stack('scripts')
</body>
</html>
