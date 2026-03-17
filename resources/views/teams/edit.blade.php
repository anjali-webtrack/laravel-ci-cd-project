<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-gray-700">
            Edit Team
        </h2>
    </x-slot>

    <div class="py-6 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow p-6">

                <h3 class="text-md font-semibold text-gray-700 mb-4">
                    Update Team Details
                </h3>

                <form action="{{ route('teams.update', $team->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <!-- Team Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Team Name
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name', $team->name) }}"
                               placeholder="Enter team name"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">

                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Description
                        </label>

                        <textarea name="description"
                                  rows="4"
                                  placeholder="Enter description"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('description', $team->description) }}</textarea>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Status
                        </label>

                        <select name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="1" {{ $team->status == 1 ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0" {{ $team->status == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="pt-4 flex gap-2">
                        <button type="submit"
                                class="px-5 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 transition">
                            Update Team
                        </button>

                        <a href="{{ route('teams.index') }}"
                           class="px-5 py-2 bg-gray-500 text-white text-sm rounded-md hover:bg-gray-600 transition">
                            Back
                        </a>
                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>