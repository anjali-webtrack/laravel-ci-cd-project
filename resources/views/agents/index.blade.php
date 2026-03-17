<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-gray-700">
            Agent List
        </h2>
    </x-slot>

    <div class="py-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow p-6">

                <!-- Header -->
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-md font-semibold text-gray-700">
                        Agents
                    </h3>

                    <a href="{{ route('agents.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 transition">
                        Add Agent
                    </a>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left text-gray-600">
                        <thead class="text-xs uppercase bg-gray-50 text-gray-500">
                            <tr>
                                <th class="px-6 py-3">ID</th>
                                <th class="px-6 py-3">Name</th>
                                <th class="px-6 py-3">Email</th>
                                <th class="px-6 py-3">Team</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse($agents as $agent)
                            <tr class="bg-white hover:bg-gray-50">
                                <td class="px-6 py-3">{{ $agent->id }}</td>
                                <td class="px-6 py-3">{{ $agent->name }}</td>
                                <td class="px-6 py-3">{{ $agent->email }}</td>
                                <td class="px-6 py-3">{{ $agent->team->name ?? 'N/A' }}</td>

                                <!-- Status -->
                                <td class="px-6 py-3">
                                    @if($agent->status == 1)
                                        <span class="px-3 py-1 text-xs font-semibold text-white bg-green-600 rounded-full">
                                            Active
                                        </span>
                                    @else
                                        <span class="px-3 py-1 text-xs font-semibold text-white bg-red-600 rounded-full">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-3 space-x-1">
                                    <a href="{{ route('agents.show', $agent->id) }}"
                                       class="px-2 py-1 bg-cyan-500 text-white rounded text-xs hover:bg-cyan-600">
                                        View
                                    </a>

                                    <a href="{{ route('agents.edit', $agent->id) }}"
                                       class="px-2 py-1 bg-yellow-400 text-white rounded text-xs hover:bg-yellow-500">
                                        Edit
                                    </a>

                                    <form action="{{ route('agents.destroy', $agent->id) }}"
                                          method="POST"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-2 py-1 bg-red-500 text-white rounded text-xs hover:bg-red-600"
                                                onclick="return confirm('Delete this agent?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-400">
                                    No agents found.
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