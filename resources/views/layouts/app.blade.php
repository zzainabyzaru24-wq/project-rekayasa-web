<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profile Mahasiswa - Unpam</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .profile-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
        }

        .profile-header-bg {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            height: 100px;
        }

        /* FOTO DI TENGAH */
        .profile-avatar-wrapper {
            margin-top: -60px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .profile-avatar {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border: 4px solid #ffffff;
        }

        .info-list-item {
            border-bottom: 1px dashed #e9ecef;
            padding-bottom: 12px;
            margin-bottom: 12px;
        }

        .info-list-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
    </style>
</head>

<body class="bg-light d-flex flex-column min-vh-100">

    @include('partials.header')
    <main>
        @yield('content')
    </main>
    @include('partials.footer')
   

</body>
</html>