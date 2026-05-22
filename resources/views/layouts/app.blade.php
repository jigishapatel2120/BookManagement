<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Book Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <style>
        body {
            background: #f4f7fc;
        }
        .content-area{
            padding:30px;
        }
        .custom-card{
            border:none;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 5px 20px rgba(0,0,0,.08);
        }
        .table img{
            border-radius:10px;
            object-fit:cover;
        }
        .page-title{
            font-weight:700;
            color:#2c3e50;
        }
        .top-navbar{
            background:linear-gradient(90deg,#4e73df,#224abe);
        }
        .btn{
            border-radius:10px;
        }
        .card{
            border:none;
            border-radius:20px;
            box-shadow:0px 5px 15px rgba(0,0,0,0.08);
        }
        .form-control{
            border-radius:10px;
            padding:12px;
        }
    </style>
</head>
<body>
@include('layouts.navigation')
<div class="container-fluid">
    <div class="row">
        @include('components.sidebar')
        <div class="col-md-10 content-area">
            @yield('content')
            {{ $slot ?? '' }}
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
