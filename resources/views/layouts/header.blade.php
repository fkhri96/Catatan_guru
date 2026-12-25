<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Catatan Guru, aplikasi pencatatan mengajar dan absensi SMK Muhammadiyah 4 Boyolali.">

    <title>Catatan Guru | {{ $title ?? 'Dashboard' }}</title>

    <link href="{{ asset('enno/assets/img/favicon.png') }}" rel="icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Local icons & DataTables -->
    <link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('sbadmin2/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

    <!-- Bootstrap grid/components for existing views -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Catatan Guru Design System (DESIGN.md) -->
    <link href="{{ asset('css/catatan-design.css') }}?v={{ filemtime(public_path('css/catatan-design.css')) }}" rel="stylesheet">
    <script src="{{ asset('js/theme-toggle.js') }}"></script>

    @stack('styles')
</head>
