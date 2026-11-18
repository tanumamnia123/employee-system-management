@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-50 text-gray-900 p-4 sm:p-6">

    <div class="max-w-7xl mx-auto">

        <!-- PAGE HEADER -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

            <div>
                <h1 class="text-xl font-bold text-gray-800">
                    Location Assignment
                </h1>

                <div class="flex items-center gap-2 text-xs text-gray-500 mt-2">
                    <span>Location Management</span>
                    <span>›</span>
                    <span class="text-gray-800 font-medium">Location Assignment</span>
                </div>
            </div>

            <a href="{{ route('location-access.create') }}"
   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-md text-white text-xs font-semibold transition shadow-sm"
   style="background-color: #781267;"
   onmouseover="this.style.backgroundColor='#5f0e50'"
   onmouseout="this.style.backgroundColor='#781267'">

    <span class="text-base">+</span>
    Assign Location

</a>

        </div>


        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-lg mb-5 text-sm">
                {{ session('success') }}
            </div>
        @endif


        <!-- STATISTICS -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

            <div class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm">
                <p class="text-xs font-semibold text-gray-500 uppercase">
                    Total HR Users
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mt-2">
                    {{ $hrUsers->count() }}
                </h2>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm">
                <p class="text-xs font-semibold text-gray-500 uppercase">
                    Total Locations
                </p>

                <h2 class="text-2xl font-bold text-gray-800 mt-2">
                    {{ $locations->count() }}
                </h2>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm">
                <p class="text-xs font-semibold text-gray-500 uppercase">
                    Assigned HR Users
                </p>

                <h2 class="text-2xl font-bold text-blue-600 mt-2">
                    {{ $hrUsers->filter(fn($user) => $user->locations->isNotEmpty())->count() }}
                </h2>
            </div>

        </div>


        <!-- SEARCH AND TABLE -->
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">

            <!-- TABLE HEADER -->
            <div class="p-5 sm:p-6 border-b border-gray-200">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>
                        <h2 class="text-sm font-bold text-gray-800">
                            HR Location Assignments
                        </h2>

                        <p class="text-xs text-gray-500 mt-1">
                            View and manage locations assigned to HR users.
                        </p>
                    </div>

                    <div class="w-full sm:w-72">

                        <input type="text"
                               id="searchHR"
                               placeholder="Search HR name or email..."
                               class="w-full bg-white border border-gray-300 rounded-md px-3 py-2.5 text-sm text-gray-800 placeholder-gray-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none">

                    </div>

                </div>

            </div>


            <!-- TABLE -->
            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-50 border-b border-gray-200">

                        <tr class="text-xs font-semibold text-gray-600 uppercase">

                            <th class="px-5 py-4">#</th>

                            <th class="px-5 py-4">HR Information</th>

                            <th class="px-5 py-4">Assigned Locations</th>

                            <th class="px-5 py-4">Total Locations</th>

                            <th class="px-5 py-4">Status</th>

                            <th class="px-5 py-4 text-center">Action</th>

                        </tr>

                    </thead>


                    <tbody id="hrTableBody" class="divide-y divide-gray-100">

                        @forelse($hrUsers as $index => $hrUser)

                            <tr class="hover:bg-gray-50 transition hr-row">

                                <!-- SERIAL NUMBER -->
                                <td class="px-5 py-4 text-sm text-gray-500">
                                    {{ $index + 1 }}
                                </td>


                                <!-- HR INFORMATION -->
                                <td class="px-5 py-4">

                                    <div class="hr-name text-sm font-semibold text-gray-800">
                                        {{ $hrUser->name }}
                                    </div>

                                    <div class="hr-email text-xs text-gray-500 mt-1">
                                        {{ $hrUser->email }}
                                    </div>

                                </td>


                                <!-- ASSIGNED LOCATIONS -->
                                <td class="px-5 py-4">

                                    @forelse($hrUser->locations as $location)

                                        <span class="inline-block bg-blue-50 border border-blue-100 text-blue-700 text-xs font-medium px-2.5 py-1 rounded-md mr-1 mb-1">
                                            {{ $location->name }}
                                        </span>

                                    @empty

                                        <span class="text-xs text-gray-400">
                                            No location assigned
                                        </span>

                                    @endforelse

                                </td>


                                <!-- TOTAL LOCATIONS -->
                                <td class="px-5 py-4">

                                    <span class="text-sm font-semibold text-gray-700">
                                        {{ $hrUser->locations->count() }}
                                    </span>

                                </td>


                                <!-- STATUS -->
                                <td class="px-5 py-4">

                                    @if($hrUser->locations->isNotEmpty())

                                        <span class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 border border-green-200 px-2.5 py-1 rounded-full text-xs font-semibold">
                                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                            Assigned
                                        </span>

                                    @else

                                        <span class="inline-flex items-center gap-1.5 bg-yellow-50 text-yellow-700 border border-yellow-200 px-2.5 py-1 rounded-full text-xs font-semibold">
                                            <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full"></span>
                                            Pending
                                        </span>

                                    @endif

                                </td>


                                <!-- ACTION -->
                                <td class="px-5 py-4 text-center">

                                    <a href="{{ route('location-access.edit', $hrUser->id) }}"
   class="inline-flex items-center justify-center px-3 py-2 rounded-md border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold transition">
    Manage
</a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">

                                    <p class="text-sm font-semibold text-gray-700">
                                        No HR users found
                                    </p>

                                    <p class="text-xs text-gray-500 mt-2">
                                        HR users will appear here once they are created.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <!-- TABLE FOOTER -->
            <div class="px-5 py-4 border-t border-gray-200 bg-gray-50">

                <p class="text-xs text-gray-500">
                    Showing {{ $hrUsers->count() }} HR users
                </p>

            </div>

        </div>


        <!-- FOOTER -->
        <p class="text-xs text-gray-400 text-center mt-6">
            Employee Information System · Location Management
        </p>

    </div>

</div>


<!-- SEARCH SCRIPT -->
<script>
    document.getElementById('searchHR').addEventListener('input', function () {

        let searchValue = this.value.toLowerCase();

        document.querySelectorAll('.hr-row').forEach(function (row) {

            let name = row.querySelector('.hr-name').textContent.toLowerCase();
            let email = row.querySelector('.hr-email').textContent.toLowerCase();

            row.style.display =
                name.includes(searchValue) || email.includes(searchValue)
                ? ''
                : 'none';

        });

    });
</script>

@endsection
