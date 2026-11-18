
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Login - Employee Information System')</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .brand-color {
            background-color: #781267;
        }

        .brand-text {
            color: #781267;
        }

        .brand-border:focus {
            border-color: #781267;
            outline: none;
            box-shadow: 0 0 0 3px rgba(120, 18, 103, 0.12);
        }
    </style>

    @stack('styles')
</head>

<body class="bg-gray-100">

    @yield('content')

    @stack('scripts')

</body>
</html>
