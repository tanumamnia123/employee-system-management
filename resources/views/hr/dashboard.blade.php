@extends('layouts.app')

@section('title', 'HR Dashboard')

@section('content')

<div class="min-h-screen flex bg-gray-100">

    <!-- Common Sidebar -->
   

    <!-- Right Side Content -->
    <div class="flex-1">

        <!-- Header -->
        

        <!-- Dashboard Content -->
        <div class="p-8">

             <div class="rounded-xl p-6 text-white mb-8"
             style="background-color: #781267;">
            <h1 class="text-3xl font-bold">HR Dashboard</h1>
            <p class="mt-2">Welcome, {{ Auth::user()->name }}!</p>
        </div>
            <p class="text-gray-500 mt-2">
                Manage employee information and HR activities.
            </p>

            <div class="grid md:grid-cols-3 gap-6 mt-8">

                <div class="bg-white p-6 rounded-xl shadow">
                    <h3 class="text-lg font-semibold brand-text">
                        Employee Management
                    </h3>
                    <p class="text-gray-500 mt-2">
                        Manage employee profiles.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <h3 class="text-lg font-semibold brand-text">
                        Leave Management
                    </h3>
                    <p class="text-gray-500 mt-2">
                        Manage employee leaves.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <h3 class="text-lg font-semibold brand-text">
                        HR Activities
                    </h3>
                    <p class="text-gray-500 mt-2">
                        Manage HR operations.
                    </p>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection
