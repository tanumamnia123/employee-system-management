
@extends('layouts.app')

@section('content')

<div class="flex min-h-screen bg-gray-100">

   

    <div class="flex-1 p-8">

        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Company Management
                </h1>
                <p class="text-gray-500 mt-2">
                    Manage parent and subsidiary companies.
                </p>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        <!-- Validation Errors -->
        @if($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-5">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Add Company Form -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">

            <h2 class="text-lg font-semibold text-gray-800 mb-5">
                Add New Company
            </h2>

            <form method="POST" action="{{ route('companies.store') }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">
                            Company Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter company name"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-700"
                            required
                        >
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">
                            Company Type
                        </label>

                        <select
    name="company_type"
    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-700"
    required
>
    <option value="">Select Company Type</option>

    @if(!$parentExists)
        <option value="parent" {{ old('company_type') == 'parent' ? 'selected' : '' }}>
            Parent Company
        </option>
    @endif

    <option value="subsidiary" {{ old('company_type') == 'subsidiary' ? 'selected' : '' }}>
        Subsidiary Company
    </option>
</select>
                    </div>
                    <!-- Locations -->
<div class="md:col-span-2">

    <label class="block text-gray-700 font-medium mb-2">
        Company Locations
    </label>

    <div id="location-container">

        <div class="flex gap-3 mb-3">
            <input
                type="text"
                name="locations[]"
                placeholder="Enter location name"
                class="w-full border border-gray-300 rounded-lg px-4 py-3"
                required
            >

            <button
                type="button"
                onclick="this.parentElement.remove()"
                class="bg-red-500 text-white px-4 rounded-lg">
                Remove
            </button>
        </div>

    </div>

    <button
        type="button"
        onclick="addLocation()"
        class="bg-gray-200 px-4 py-2 rounded-lg mt-2">
        + Add More Location
    </button>
 <button
                    type="submit"
                    class="mt-5 brand-color text-white px-3 py-2 float-right rounded-sm hover:opacity-90"
                >
                    + Add Company
                </button>
</div>

                </div>

               

            </form>
        </div>

        <!-- Company List -->
        <div class="bg-white rounded-xl shadow overflow-hidden">

            <div class="p-6 border-b">
                <h2 class="text-xl font-semibold text-gray-800">
                    Company List
                </h2>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-100 text-gray-600">
                        <tr>
                            <th class="px-6 py-4">#</th>
                            <th class="px-6 py-4">Company Name</th>
                            <th class="px-6 py-4">Company Type</th>
                            <th class="px-6 py-4">Total Locations</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">

                        @forelse($companies as $company)

                            <tr>
                                <td class="px-6 py-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ $company->name }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ ucfirst($company->company_type) }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $company->locations->count() }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    No companies added yet.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>
</div>

@endsection
<script>
function addLocation() {
    const container = document.getElementById('location-container');

    const div = document.createElement('div');

    div.className = 'flex gap-3 mb-3';

    div.innerHTML = `
        <input
            type="text"
            name="locations[]"
            placeholder="Enter location name"
            class="w-full border border-gray-300 rounded-lg px-4 py-3"
            required
        >

        <button
            type="button"
            onclick="this.parentElement.remove()"
            class="bg-red-500 text-white px-4 rounded-lg">
            Remove
        </button>
    `;

    container.appendChild(div);
}
</script>