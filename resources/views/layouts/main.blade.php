<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>PC Build Tracker</title>

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
    >
    
    <link rel="stylesheet" href="css/custom.css">
</head>

<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="/">
                PC Build Tracker
            </a>
        </div>
    </nav>

    @yield('content')

    <footer class="site-footer bg-dark text-light py-3">
        <div class="container text-center">
            <small>PC Build Tracker</small>
        </div>
    </footer>
</body>

</html>