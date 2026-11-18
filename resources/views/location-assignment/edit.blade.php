
@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-50 text-gray-900 p-4 sm:p-6">

    <div class="max-w-5xl mx-auto">

        <!-- PAGE HEADER -->
        <div class="mb-5">
            <h1 class="text-xl font-bold text-gray-800">
                Edit Location Assignment
            </h1>

            <div class="flex items-center gap-2 text-xs text-gray-500 mt-2">
                <span>Location Management</span>
                <span>›</span>
                <span>Location Assignment</span>
                <span>›</span>
                <span class="text-gray-800 font-medium">Edit</span>
            </div>
        </div>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-lg mb-5 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- ERROR MESSAGES -->
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-lg mb-5">
                <p class="font-semibold mb-2">Please fix these errors:</p>

                <ul class="list-disc pl-5 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- EDIT LOCATION ASSIGNMENT FORM -->
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">

            <form action="{{ route('location-access.update', $hrUser->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="p-5 sm:p-6">

                    <div class="space-y-4">

                        <!-- SELECT HR -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-2">
                                Select HR User
                            </label>

                            <select name="user_id"
                                    disabled
                                    class="w-full bg-gray-100 border border-gray-300 rounded-md px-3 py-2.5 text-sm text-gray-800 outline-none">

                                <option value="{{ $hrUser->id }}" selected>
                                    {{ $hrUser->name }} ({{ $hrUser->email }})
                                </option>

                            </select>

                            <p class="text-xs text-gray-500 mt-1">
                                You are editing the location assignment of this HR user.
                            </p>
                        </div>

                        <!-- SELECT LOCATIONS -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-2">
                                Assign Locations
                            </label>

                            <div class="bg-gray-50 border border-gray-200 rounded-md p-4 h-[280px] overflow-y-auto">

                                @forelse($locations as $location)

                                    <label class="flex items-center gap-3 text-sm text-gray-700 cursor-pointer mb-3">

                                        <input type="checkbox"
                                               name="location_ids[]"
                                               value="{{ $location->id }}"
                                               @checked(
                                                   in_array(
                                                       $location->id,
                                                       old('location_ids', $hrUser->locations->pluck('id')->toArray())
                                                   )
                                               )
                                               class="h-4 w-4 accent-blue-600 cursor-pointer">

                                        <span>
                                            <span class="font-medium text-gray-800">
                                                {{ $location->name }}
                                            </span>

                                            <span class="block text-xs text-gray-500 mt-1">
                                                {{ $location->company->name ?? 'No Company' }}
                                            </span>
                                        </span>

                                    </label>

                                @empty

                                    <p class="text-sm text-gray-500 text-center py-8">
                                        No locations available. Please create locations first.
                                    </p>

                                @endforelse

                            </div>
                        </div>

                        <!-- IMPORTANT NOTICE -->
                        <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">

                            <h3 class="text-sm font-bold text-yellow-800 mb-2">
                                <span class="mr-1">ⓘ</span>
                                Important Notice:
                            </h3>

                            <ul class="list-disc pl-5 space-y-1 text-xs text-yellow-700">

                                <li>
                                    Previously assigned locations are automatically selected.
                                </li>

                                <li>
                                    You can select or deselect locations as required.
                                </li>

                                <li>
                                    Clicking Update Assignment will replace previous assignments with your selected locations.
                                </li>

                                <li>
                                    Head Office HR access to all employees should be configured separately.
                                </li>

                            </ul>

                        </div>

                    </div>

                </div>

                <!-- FORM FOOTER -->
                <div class="px-5 sm:px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end gap-3">

                    <a href="{{ route('location-access.index') }}"
                       class="px-4 py-2 rounded-md border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 text-xs font-semibold transition">
                        CANCEL
                    </a>

                    <button type="submit"
    class="px-5 py-2 rounded-md text-white text-xs font-semibold transition shadow-sm"
    style="background-color: #781267;">
    UPDATE ASSIGNMENT
</button>

                </div>

            </form>

        </div>

        <!-- FOOTER -->
        <p class="text-xs text-gray-400 text-center mt-6">
            Employee Information System · Location Management
        </p>

    </div>

</div>

@endsection
