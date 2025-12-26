<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Siakad</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @livewireStyles
</head>

<body class="bg-light">

    {{-- Container utama --}}
    <div class="min-vh-100 d-flex align-items-center justify-content-center">
        {{-- Variabel $slot akan menampung konten dari livewire/login.blade.php --}}
        <div class="container">
            <div class="row min-vh-100 align-items-center justify-content-center">
                <div class="col-12 col-md-6 col-lg-4">

                    <div class="text-center mb-4">
                        <div class="bg-primary bg-gradient text-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm mb-3"
                            style="width: 64px; height: 64px;">
                            <i class="bi bi-mortarboard-fill fs-2"></i>
                        </div>
                        <p class="text-muted small">Sistem Informasi Manajemen Sekolah</p>
                    </div>

                    @livewire('auth.login')

                </div>
            </div>
        </div>

    </div>

    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
