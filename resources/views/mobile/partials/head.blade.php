<head lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Pusaka V2 </title>
    <meta name="Googlebot" content="noindex" />
    <meta name="description" content="Pusaka">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- ::::::::::::::Favicon icon::::::::::::::-->
    <link rel="shortcut icon" href="{{ asset('mobile') }}/assets/images/favicon.ico" type="image/png">

    <script>
        // Ignore this in your implementation
        window.isMbscDemo = true;
    </script>

    @laravelPWA

    <!-- ::::::::::::::All CSS Files here :::::::::::::: -->

    <!-- Plugin CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />

    <!-- Style CSS -->
    <link rel="stylesheet" href="{{ asset('mobile') }}/assets/css/style.min.css">

    {{-- Preload Image --}}
    @if (isset($banner) && Request::is('/'))
        @foreach ($banner as $k)
            <link rel="preload" as="image" href="{{ config('do.url') . $k->path_banner }}">
        @endforeach
    @endif

    <style>
        .product-gallery-details {
            padding: 20px 20px;
        }

        .product-gallery-details p {
            margin-bottom: 20px;
        }

        .user-event-area,
        .user-event-area .user-event--merging {
            gap: 45px;
        }

        .horizontal-line {
            display: flex;
            align-items: center;
            text-align: center;
            color: #999;
        }

        .horizontal-line::before,
        .horizontal-line::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid #999;
        }

        .horizontal-line::before {
            margin-right: 1em;
        }

        .horizontal-line::after {
            margin-left: 1em;
        }
    </style>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-0E1X3YLY3E%22%3E"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-0E1X3YLY3E');
    </script>

    {{-- Fontawesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

</head>
