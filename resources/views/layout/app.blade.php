<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $appSetting->app_name }} | {{ $title ?? '' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    @if ($appSetting->googleFontUrl())
        <link rel="stylesheet" href="{{ $appSetting->googleFontUrl() }}">
    @endif
    <link rel="stylesheet" href="{{ asset('asset/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/sweetalert2.min.css') }}">
    <style>
        :root {
            --app-font-accent: {!! $appSetting->fontCssFamily() !!};
        }

        h1, h2, h3, h4, h5, h6,
        .h1, .h2, .h3, .h4, .h5, .h6,
        #sidebar h4,
        .card-header,
        .card-title {
            font-family: var(--app-font-accent);
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            @include('layout.sidebar')

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <!-- Header / Greeting -->
                <div
                    class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">{{ $title ?? '' }}</h1>
                </div>

                @yield('content')
            </main>
        </div>
    </div>
    <script src="{{ asset('asset/jquery.min.js') }}"></script>
    <script src="{{ asset('asset/datatables.min.js') }}"></script>
    <script src="{{ asset('asset/sweetalert2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('table').DataTable();
        })
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    @if (session('success'))
        <script>
            Swal.fire({
                title: 'sukses',
                text: "{{ session('success') }}",
                icon: 'success'
            })
        </script>
    @endif
</body>

</html>
