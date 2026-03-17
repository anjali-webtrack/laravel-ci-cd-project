<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-gray-700">
            Team Details
        </h2>
    </x-slot>

    <div class="py-6 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow p-6">

                <!-- Team Name -->
                <h3 class="text-xl font-bold text-gray-800 mb-2">
                    {{ $team->name }}
                </h3>

                <!-- Description -->
                <p class="text-gray-500 mb-4">
                    {{ $team->description }}
                </p>

                <!-- Status -->
                <div class="mb-4">
                    <span class="text-sm font-semibold text-gray-700">
                        Status:
                    </span>

                   @if($team->status == 1)
    <span class="ml-2 px-3 py-1 text-xs font-semibold text-white bg-green-600 rounded-full">
        Active
    </span>
@else
    <span class="ml-2 px-3 py-1 text-xs font-semibold text-white bg-red-600 rounded-full">
        Inactive
    </span>
@endif
                </div>

               <div class="pt-6 border-t mt-6">
    <a href="{{ route('teams.index') }}"
       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md shadow hover:bg-blue-700 transition">
        ← Back to Teams
    </a>
</div>

            </div>

        </div>
    </div>
</x-app-layout>