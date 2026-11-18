
@extends('layouts.guest')



@section('content')

<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4 py-10">

    <div class="w-full max-w-5xl bg-white rounded-2xl shadow-2xl overflow-hidden grid md:grid-cols-2">

        <!-- Left Side -->
        <div class="brand-color text-white p-10 flex flex-col justify-center">

            <div class="mb-10">
                <div class="w-14 h-14 rounded-xl bg-white/20 flex items-center justify-center text-2xl font-bold mb-6">
                    EIS
                </div>

                <h1 class="text-3xl font-bold mb-4">
                    Employee Information System
                </h1>

                <p class="text-white/80 leading-7">
                    Manage employee information, HR activities
                    and company workforce from one place.
                </p>
            </div>

            <div class="border-t border-white/20 pt-6">
                <p class="text-sm text-white/70">
                    Secure access for authorized HR personnel.
                </p>
            </div>

        </div>

        <!-- Right Side: Login Form -->
        <div class="p-8 md:p-12 flex flex-col justify-center">

            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-800">
                    Welcome Back!
                </h2>

                <p class="text-gray-500 mt-2">
                    Please login to your HR account.
                </p>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 rounded-lg p-3 mb-5 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

          <form method="POST" action="{{ route('login') }}">
    @csrf
                <!-- Email -->
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                        class="brand-border w-full border border-gray-300 rounded-lg px-4 py-3 text-gray-700 transition"
                    >
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        class="brand-border w-full border border-gray-300 rounded-lg px-4 py-3 text-gray-700 transition"
                    >
                </div>

                <!-- Login Button -->
                <button
                    type="submit"
                    class="brand-color w-full text-white font-semibold py-3 rounded-lg hover:opacity-90 transition shadow-lg"
                >
                    Login to Account
                </button>

            </form>

            <p class="text-center text-gray-400 text-xs mt-8">
                © {{ date('Y') }} Employee Information System.
                All Rights Reserved.
            </p>

        </div>

    </div>

</div>

@endsection
