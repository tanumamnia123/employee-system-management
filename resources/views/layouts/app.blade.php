<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Employee Information System')</title>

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

        #sidebar {
            transition: transform 0.3s ease-in-out;
        }
    </style>

    @stack('styles')

</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        {{-- SIDEBAR --}}
        @include('layouts.partials.sidebar')


        {{-- MAIN SECTION --}}
        <div class="flex-1 min-w-0 flex flex-col">

            {{-- NAVBAR --}}
            @include('layouts.partials.navbar')


            {{-- MAIN CONTENT --}}
            <main class="flex-1 min-w-0 bg-gray-100 p-4 sm:p-6">

                @yield('content')

            </main>


            {{-- FOOTER --}}
            <footer class="bg-white border-t border-gray-200 px-6 py-3 text-center">

                <p class="text-xs text-gray-500">
                    © {{ date('Y') }} Employee Information System. All Rights Reserved.
                </p>

            </footer>

        </div>

    </div>


    {{-- MOBILE SIDEBAR OVERLAY --}}
    <div id="sidebarOverlay"
         onclick="toggleSidebar()"
         class="hidden fixed inset-0 bg-black/40 z-40 lg:hidden">
    </div>


    {{-- GLOBAL SCRIPTS --}}
    @stack('scripts')


    <script>

        // SIDEBAR TOGGLE
        function toggleSidebar() {

            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            if (!sidebar || !overlay) return;

            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');

        }


        // PROFILE DROPDOWN
        function toggleProfileDropdown() {

            const dropdown = document.getElementById('profileDropdown');

            if (!dropdown) return;

            dropdown.classList.toggle('hidden');

        }


        // PERMISSION MENU
        function togglePermissionMenu() {

            const menu = document.getElementById('permissionSubmenu');
            const arrow = document.getElementById('permissionArrow');

            if (!menu || !arrow) return;

            menu.classList.toggle('hidden');
            arrow.classList.toggle('rotate-180');

        }

    </script>

</body>

</html>