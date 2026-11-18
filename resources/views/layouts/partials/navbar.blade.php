
@php
    use Illuminate\Support\Facades\Auth;

    $user = Auth::user();

    $role = $user->getRoleNames()->first() ?? 'User';

    $pageTitle = ucwords(str_replace(
        ['.', '-', '_'],
        ' ',
        request()->route()?->getName() ?? 'Dashboard'
    ));
@endphp

<header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-40">

    {{-- LEFT SECTION --}}
    <div class="flex items-center gap-4">

        {{-- MOBILE SIDEBAR BUTTON --}}
        <button type="button"
                onclick="toggleSidebar()"
                class="lg:hidden p-2 rounded-md hover:bg-gray-100 text-gray-600">

            <svg class="w-6 h-6"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M4 6h16M4 12h16M4 18h16"/>

            </svg>

        </button>

        {{-- PAGE TITLE --}}
        <div>
            <h1 class="text-base sm:text-lg font-bold text-gray-800">
                {{ $pageTitle }}
            </h1>

            <p class="hidden sm:block text-xs text-gray-500">
                Employee Information System
            </p>
        </div>

    </div>


    {{-- RIGHT SECTION --}}
    <div class="flex items-center gap-3 sm:gap-5">

        {{-- NOTIFICATION --}}
        <button type="button"
                class="relative p-2 rounded-full hover:bg-gray-100 text-gray-600">

            <svg class="w-5 h-5"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.8"
                      d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>

            </svg>

            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>

        </button>


        {{-- USER PROFILE DROPDOWN --}}
        <div class="relative">

            <button type="button"
                    onclick="toggleProfileDropdown()"
                    class="flex items-center gap-2 sm:gap-3 hover:bg-gray-50 rounded-lg p-2 transition">

                {{-- PROFILE AVATAR --}}
                <div class="w-9 h-9 rounded-full flex items-center justify-center text-white font-bold text-sm"
                     style="background-color: #781267;">

                    {{ strtoupper(substr($user->name, 0, 1)) }}

                </div>

                {{-- USER DETAILS --}}
                <div class="hidden sm:block text-left">

                    <p class="text-sm font-semibold text-gray-800">
                        {{ $user->name }}
                    </p>

                    <p class="text-xs text-gray-500">
                        {{ $role }}
                    </p>

                </div>

                {{-- ARROW --}}
                <svg class="w-4 h-4 text-gray-500"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M19 9l-7 7-7-7"/>

                </svg>

            </button>


            {{-- DROPDOWN MENU --}}
            <div id="profileDropdown"
                 class="hidden absolute right-0 mt-3 w-56 bg-white border border-gray-200 rounded-lg shadow-lg overflow-hidden">

                <div class="px-4 py-3 border-b border-gray-100">

                    <p class="text-sm font-semibold text-gray-800">
                        {{ $user->name }}
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        {{ $user->email }}
                    </p>

                </div>

                <div class="p-2">

                    <div class="px-3 py-2 text-xs text-gray-500">
                        Role: {{ $role }}
                    </div>

                    <form method="POST" action="{{ route('logout') }}">

                        @csrf

                        <button type="submit"
                                class="w-full text-left px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-md">

                            Logout

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</header>


<script>
    function toggleProfileDropdown() {
        document.getElementById('profileDropdown')
            .classList.toggle('hidden');
    }

    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');

        if (sidebar) {
            sidebar.classList.toggle('-translate-x-full');
        }
    }
</script>