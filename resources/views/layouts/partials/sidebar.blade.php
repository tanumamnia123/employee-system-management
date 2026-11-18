
@php
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Route;

   $user = Auth::user();

if ($user->hasRole('Human Resource')) {

    // Check Head Office HR
    $isHeadOfficeHR = $user->locations()
        ->where('locations.name', 'Head Office')
        ->exists();

    if ($isHeadOfficeHR) {

        // Head Office HR gets all menus
        $allowedPermissionIds = DB::table('permissions')->pluck('id');

    } else {

        // Plant HR gets only individually assigned permissions
        $allowedPermissionIds = $user->getDirectPermissions()->pluck('id');

    }

    // Allow parent menu when a child menu is assigned
    $parentPermissionIds = DB::table('permissions')
        ->whereIn('id', $allowedPermissionIds)
        ->whereNotNull('parent_id')
        ->pluck('parent_id');

    $allowedPermissionIds = $allowedPermissionIds
        ->merge($parentPermissionIds)
        ->unique();

} else {

    $allowedPermissionIds = $user->getAllPermissions()->pluck('id');

}
    
    $dashboardRoute = match (true) {
        $user->hasRole('Human Resource') => 'hr.dashboard',
        $user->hasRole('Manager') => 'manager.dashboard',
        $user->hasRole('Employee') => 'employee.dashboard',
        default => null,
    };

  
    $routeMap = [

        // HR Routes
        'role_permissions' => 'role-permissions.index',
        'role'             => 'roles.index',
        'permission'       => 'permissions.index',
        'department'       => 'departments.index',
        'employee'         => 'employees',
        'employees'        => 'employees',
        'company'        => 'companies.index',
        'location'         => 'locations.index',
        'locations'        => 'locations.index',

        'location assignment' => 'location-access.index',

        // Employee Routes
        'my_profile'       => 'employee.profile',
        'apply_leave'      => 'employee.leave.create',

        // Manager Routes
        'my_team'          => 'manager.team.index',
        'leave_requests'   => 'manager.leave-requests.index',
    ];

    // 4. Parent Menus
    $menus = DB::table('permissions')
        ->where('type', 'menu')
        ->whereNull('parent_id')
        ->where('name', '!=', 'dashboard')
        ->whereIn('id', $allowedPermissionIds)
        ->orderBy('sort_order')
        ->get();

    // 5. Child Menus
    $menuChildren = DB::table('permissions')
        ->where('type', 'menu')
        ->whereIn('parent_id', $menus->pluck('id'))
        ->whereIn('id', $allowedPermissionIds)
        ->orderBy('sort_order')
        ->get();

    // 6. SVG Icons
    $icons = [
        'role_permissions' => 'M12 15l3.5 2 0.5-4 3-2-3-2-.5-4L12 7l-3.5-2L8 9l-3 2 3 2 .5 4z',

        'role' => 'M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8',

        'permission' => 'M9 12l2 2 4-4 M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z',

        'department' => 'M3 21h18 M5 21V7l8-4v18 M19 21V11l-6-4',

        'employee' => 'M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8',

        'employees' => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2 M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8',

        'companies' => 'M3 21h18 M5 21V7l8-4v18 M19 21V11l-6-4',

        'location' => 'M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0z M12 10a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z',

        'locations' => 'M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0z M12 10a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z',

        'user_locations' => 'M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7z M12 9a2 2 0 1 0 0-4 2 2 0 0 0 0 4z',

        'hr_location' => 'M3 21h18 M5 21V7l8-4v18 M19 21V11l-6-4',
    ];

    // 7. Default Icon
    $defaultIcon = 'M4 6h16 M4 12h16 M4 18h16';

@endphp


<aside class="w-64 brand-color text-white min-h-screen flex flex-col">

    <!-- LOGO -->
    <div class="px-6 py-8 text-center border-b border-white/10">

        <h1 class="text-3xl font-bold tracking-wide">EIS</h1>

        <p class="text-sm mt-2 text-white/70">
            Employee Information System
        </p>

    </div>


    <!-- NAVIGATION -->
    <nav class="mt-6 px-4 space-y-2 flex-1">

        <!-- DASHBOARD -->
        @if($dashboardRoute && Route::has($dashboardRoute))

            <a href="{{ route($dashboardRoute) }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition
               {{ request()->routeIs($dashboardRoute) ? 'bg-white/20' : 'hover:bg-white/10' }}">

                <svg class="w-5 h-5 shrink-0"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24"
                     stroke-width="1.8">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M3 3h7v7H3z M14 3h7v7h-7z M14 14h7v7h-7z M3 14h7v7H3z"/>

                </svg>

                <span>Dashboard</span>

            </a>

        @endif


        <!-- DYNAMIC DATABASE MENUS -->
        @foreach($menus as $menu)

            @php

                $children = $menuChildren->where('parent_id', $menu->id);

                // Parent Route Mapping
                $parentRoute = $routeMap[$menu->name] ?? null;

                $parentHasRoute = $parentRoute && Route::has($parentRoute);

                $isActive = $parentHasRoute
                    && request()->routeIs($parentRoute);

                $menuIcon = $icons[$menu->name] ?? $defaultIcon;

                // Child Active Check
                $hasActiveChild = false;

                foreach ($children as $child) {

                    $childRoute = $routeMap[$child->name] ?? null;

                    if (
                        $childRoute &&
                        Route::has($childRoute) &&
                        request()->routeIs($childRoute)
                    ) {
                        $hasActiveChild = true;
                        break;
                    }
                }

                $submenuId = 'submenu-' . $menu->id;
                $arrowId = 'arrow-' . $menu->id;

            @endphp


            <div>

                @if($children->count() > 0)

                    <!-- PARENT DROPDOWN -->

                    <button
                        type="button"
                        onclick="toggleDynamicMenu('{{ $submenuId }}', '{{ $arrowId }}')"
                        class="w-full flex items-center justify-between px-4 py-3 rounded-lg transition
                        {{ $hasActiveChild ? 'bg-white/15' : 'hover:bg-white/10' }}">

                        <span class="flex items-center gap-3">

                            <svg class="w-5 h-5 shrink-0"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24"
                                 stroke-width="1.8">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="{{ $menuIcon }}"/>

                            </svg>

                            <span>{{ $menu->label }}</span>

                        </span>

                        <svg id="{{ $arrowId }}"
                             class="w-4 h-4 transition-transform duration-200
                             {{ $hasActiveChild ? 'rotate-180' : '' }}"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24"
                             stroke-width="2">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M19 9l-7 7-7-7"/>

                        </svg>

                    </button>


                    <!-- CHILD MENUS -->

                    <div id="{{ $submenuId }}"
                         class="{{ $hasActiveChild ? '' : 'hidden' }} ml-5 mt-2 space-y-1 border-l border-white/20 pl-3">

                        @foreach($children as $child)

                            @php

                                // Child Route Mapping
                                $childRoute = $routeMap[$child->name] ?? null;

                                $childHasRoute = $childRoute && Route::has($childRoute);

                                $childActive = $childHasRoute
                                    && request()->routeIs($childRoute);

                                $childIcon = $icons[$child->name] ?? $defaultIcon;

                            @endphp

                            <a href="{{ $childHasRoute ? route($childRoute) : '#' }}"
                               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
                               {{ $childActive ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">

                                <svg class="w-4 h-4 shrink-0"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24"
                                     stroke-width="1.8">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="{{ $childIcon }}"/>

                                </svg>

                                <span>{{ $child->label }}</span>

                            </a>

                        @endforeach

                    </div>


                @else

                    <!-- SINGLE MAIN MENU -->

                    <a href="{{ $parentHasRoute ? route($parentRoute) : '#' }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-lg transition
                       {{ $isActive ? 'bg-white/20 text-white' : 'hover:bg-white/10' }}">

                        <svg class="w-5 h-5 shrink-0"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24"
                             stroke-width="1.8">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="{{ $menuIcon }}"/>

                        </svg>

                        <span>{{ $menu->label }}</span>

                    </a>

                @endif

            </div>

        @endforeach


        <!-- MANAGER MENUS -->
        @if($user->hasRole('Manager'))

            <!-- MY TEAM -->
            @php
                $myTeamRoute = $routeMap['my_team'];
                $myTeamHasRoute = Route::has($myTeamRoute);
            @endphp

            <a href="{{ $myTeamHasRoute ? route($myTeamRoute) : '#' }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg
               {{ request()->routeIs($myTeamRoute) ? 'bg-white/20' : 'hover:bg-white/10' }}">

                <svg class="w-5 h-5"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24"
                     stroke-width="1.8">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2 M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8"/>

                </svg>

                <span>My Team</span>

            </a>


            <!-- LEAVE REQUESTS -->
            @php
                $managerLeaveRoute = $routeMap['leave_requests'];
                $managerLeaveHasRoute = Route::has($managerLeaveRoute);
            @endphp

            <a href="{{ $managerLeaveHasRoute ? route($managerLeaveRoute) : '#' }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg
               {{ request()->routeIs($managerLeaveRoute) ? 'bg-white/20' : 'hover:bg-white/10' }}">

                <svg class="w-5 h-5"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24"
                     stroke-width="1.8">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M8 2v4 M16 2v4 M3 10h18 M5 4h14a2 2 0 0 1 2 2v14H3V6a2 2 0 0 1 2-2z"/>

                </svg>

                <span>Leave Requests</span>

            </a>

        @endif


        <!-- EMPLOYEE MENUS -->
        @if($user->hasRole('Employee'))

            <!-- MY PROFILE -->
            @php
                $profileRoute = $routeMap['my_profile'];
                $profileHasRoute = Route::has($profileRoute);
            @endphp

            <a href="{{ $profileHasRoute ? route($profileRoute) : '#' }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg
               {{ request()->routeIs($profileRoute) ? 'bg-white/20' : 'hover:bg-white/10' }}">

                <svg class="w-5 h-5"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24"
                     stroke-width="1.8">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8"/>

                </svg>

                <span>My Profile</span>

            </a>


            <!-- APPLY LEAVE -->
            @php
                $applyLeaveRoute = $routeMap['apply_leave'];
                $applyLeaveHasRoute = Route::has($applyLeaveRoute);
            @endphp

            <a href="{{ $applyLeaveHasRoute ? route($applyLeaveRoute) : '#' }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg
               {{ request()->routeIs($applyLeaveRoute) ? 'bg-white/20' : 'hover:bg-white/10' }}">

                <svg class="w-5 h-5"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24"
                     stroke-width="1.8">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M8 2v4 M16 2v4 M3 10h18 M5 4h14a2 2 0 0 1 2 2v14H3V6a2 2 0 0 1 2-2z"/>

                </svg>

                <span>Apply Leave</span>

            </a>

        @endif

    </nav>


    <!-- LOGOUT -->
    <div class="px-4 py-6 border-t border-white/10">

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button type="submit"
                    class="w-full flex items-center gap-3 text-left px-4 py-3 rounded-lg hover:bg-red-500/20 transition">

                <svg class="w-5 h-5 shrink-0"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24"
                     stroke-width="1.8">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M10 17l5-5-5-5 M15 12H3 M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>

                </svg>

                <span>Logout</span>

            </button>

        </form>

    </div>

</aside>


<!-- DROPDOWN JAVASCRIPT -->
<script>
    function toggleDynamicMenu(submenuId, arrowId) {

        const submenu = document.getElementById(submenuId);
        const arrow = document.getElementById(arrowId);

        if (submenu) {
            submenu.classList.toggle('hidden');
        }

        if (arrow) {
            arrow.classList.toggle('rotate-180');
        }

    }
</script>
