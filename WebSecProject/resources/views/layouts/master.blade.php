<!DOCTYPE html>
<html>
<head>

<title>@yield('title')</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

@include('layouts.menu')

<hr>

@yield('content')

</div>

</body>
</html>