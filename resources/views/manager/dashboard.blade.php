
@extends('layouts.app')

@section('content')

<div class="flex min-h-screen bg-gray-100">


    {{-- Main Content --}}
    <main class="flex-1 p-8">

        {{-- Header --}}
        <div class="rounded-xl p-6 text-white mb-8"
             style="background-color: #781267;">
            <h1 class="text-3xl font-bold">Manager Dashboard</h1>
            <p class="mt-2">Welcome, {{ Auth::user()->name }}!</p>
        </div>

        {{-- Dashboard Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-gray-500">My Team Members</p>
                <h2 class="text-3xl font-bold mt-3" style="color: #781267;">0</h2>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-gray-500">Pending Leave Requests</p>
                <h2 class="text-3xl font-bold mt-3 text-orange-500">0</h2>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-gray-500">Approved Leaves</p>
                <h2 class="text-3xl font-bold mt-3 text-green-600">0</h2>
            </div>

        </div>

        {{-- Team Section --}}
        <div class="bg-white rounded-xl shadow-sm p-6">

            <h2 class="text-xl font-bold text-gray-800 mb-4">
                My Team
            </h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Employee Name</th>
                            <th class="px-4 py-3">Designation</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td colspan="5"
                                class="px-4 py-8 text-center text-gray-500">
                                No team members found.
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>
        </div>

    </main>
</div>

@endsection
