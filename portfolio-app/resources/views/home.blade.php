<!DOCTYPE html>
<html>

<head>
    <title>My Portfolio - Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #1f4037, #99f2c8);
            min-height: 100vh;
        }

        .hero {
            padding: 100px 0;
            color: white;
        }

        .btn-custom {
            background-color: #ffffff;
            color: #1f4037;
            font-weight: bold;
        }

        .btn-custom:hover {
            background-color: #e6e6e6;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/"> My Portfolio</a>
            <div>
                <a class="nav-link d-inline text-white" href="/">Home</a>
                <a class="nav-link d-inline text-white" href="/about">About</a>
                <a class="nav-link d-inline text-white" href="/hobby">Hobbies</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="container text-center hero">
        <h1 class="display-4 fw-bold">Hi, I'm Denmark</h1>
        <p class="lead">LV Student | Laravel Learner | Future IT Professional</p>
        <a href="/about" class="btn btn-custom mt-3 px-4 py-2">View Aboute Me</a>
    </div>

</body>

</html>