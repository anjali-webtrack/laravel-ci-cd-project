<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-gray-700">
            Team List
        </h2>
    </x-slot>

    <div class="py-6 bg-gray-100 min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow p-6">

                <!-- Top Header -->
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-md font-semibold text-gray-700">
                        Teams
                    </h3>

                    <a href="{{ route('teams.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 transition">
                        Add Team
                    </a>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left text-gray-600">
                        <thead class="text-xs uppercase bg-gray-50 text-gray-500">
                            <tr>
                                <th class="px-6 py-3">ID</th>
                                <th class="px-6 py-3">Team Name</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse($teams as $team)
                            <tr class="bg-white hover:bg-gray-50">
                                <td class="px-6 py-3">{{ $team->id }}</td>
                                <td class="px-6 py-3">{{ $team->name }}</td>

                                <td class="px-6 py-3">
                                    @if($team->status)
                                        <span class="px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                                            Active
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-3 space-x-1">
                                    <a href="{{ route('teams.show', $team) }}"
                                       class="px-2 py-1 bg-cyan-500 text-white rounded text-xs hover:bg-cyan-600">
                                        View
                                    </a>

                                    <a href="{{ route('teams.edit', $team) }}"
                                       class="px-2 py-1 bg-yellow-400 text-white rounded text-xs hover:bg-yellow-500">
                                        Edit
                                    </a>

                                    <form action="{{ route('teams.destroy', $team) }}"
                                          method="POST"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-2 py-1 bg-red-500 text-white rounded text-xs hover:bg-red-600">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-400">
                                    No teams found.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>