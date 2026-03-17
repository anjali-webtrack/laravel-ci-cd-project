<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-gray-700">
            Edit Agent
        </h2>
    </x-slot>

    <div class="py-6 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow p-6">

                <form action="{{ route('agents.update', $agent->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Name -->
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Name
                        </label>
                        <input type="text"
                               name="name"
                               value="{{ old('name', $agent->name) }}"
                               placeholder="Enter agent name"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">

                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Email
                        </label>
                        <input type="email"
                               name="email"
                               value="{{ old('email', $agent->email) }}"
                               placeholder="Enter email"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">

                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Phone
                        </label>
                        <input type="text"
                               name="phone"
                               value="{{ old('phone', $agent->phone) }}"
                               placeholder="Enter phone number"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Team -->
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Team
                        </label>
                        <select name="team_id"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}"
                                    {{ $agent->team_id == $team->id ? 'selected' : '' }}>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Status
                        </label>
                        <select name="status"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="1" {{ $agent->status == 1 ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0" {{ $agent->status == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-5 py-2 bg-blue-600 text-white text-sm font-medium rounded-md shadow hover:bg-blue-700 transition">
                            Update Agent
                        </button>

                        <a href="{{ route('agents.index') }}"
                           class="px-5 py-2 bg-gray-500 text-white text-sm font-medium rounded-md shadow hover:bg-gray-600 transition">
                            Back
                        </a>
                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>