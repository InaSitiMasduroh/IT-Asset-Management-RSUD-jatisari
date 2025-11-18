<!DOCTYPE html>
<html>
<head>
  <title>@yield('title', 'Form Aset')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  @include('layouts.navbar')
  <div class="container mt-5">
    @yield('content')
  </div>
</body>
</html>
