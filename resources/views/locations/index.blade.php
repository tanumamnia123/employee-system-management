@extends('layouts.app')

@section('content')

<div class="flex min-h-screen bg-gray-100">

    

    <div class="flex-1 p-8">

        <h1 class="text-3xl font-bold text-gray-800 mb-2">
            Location Management
        </h1>

        <p class="text-gray-500 mb-8">
            Manage company plants and locations.
        </p>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-5">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Add Location Form -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">

            <h2 class="text-xl font-semibold mb-5">
                Add New Location
            </h2>

            <form method="POST" action="{{ route('locations.store') }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block mb-2 font-medium">
                            Select Company
                        </label>

                        <select name="company_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                            required>

                            <option value="">Select Company</option>

                            @foreach($companies as $company)
                                <option value="{{ $company->id }}"
                                    {{ old('company_id') == $company->id ? 'selected' : '' }}>
                                    {{ $company->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">
                            Location Name
                        </label>

                        <input type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter location name"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                            required>
                    </div>

                </div>

                <button type="submit"
                    class="brand-color text-white px-5 py-3 rounded-lg mt-5">
                    + Add Location
                </button>

            </form>
        </div>

        <!-- Location List -->
        <div class="bg-white rounded-lg shadow overflow-hidden">

            <div class="p-6 border-b">
                <h2 class="text-xl font-semibold">
                    Location List
                </h2>
            </div>

            <table class="w-full text-left">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-4">#</th>
                        <th class="px-6 py-4">Company Name</th>
                        <th class="px-6 py-4">Location Name</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($locations as $location)
                        <tr>
                            <td class="px-6 py-4">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4">
                                {{ $location->company->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $location->name }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-6 text-gray-500">
                                No locations added yet.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection
