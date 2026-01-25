<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Manage Polls') }}
            </h2>
            <a href="{{ route('admin.polls.create') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                New Poll
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Question
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Votes</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">End Date
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($polls as $poll)
                                <tr>
                                    <td class="px-6 py-4 font-bold">{{Str::limit($poll->question, 50)}}</td>
                                    <td class="px-6 py-4">{{ $poll->options_sum_votes_count ?? 0 }}</td>
                                    <td class="px-6 py-4">
                                        @if($poll->is_active)
                                            <span
                                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                        @else
                                            <span
                                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Closed</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        {{ $poll->end_date ? $poll->end_date->format('Y-m-d') : 'No Limit' }}</td>
                                    <td class="px-6 py-4 text-right text-sm">
                                        <form action="{{ route('admin.polls.toggle', $poll->id) }}" method="POST"
                                            class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-blue-600 hover:text-blue-900 mr-2">
                                                {{ $poll->is_active ? 'Close' : 'Open' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.polls.destroy', $poll->id) }}" method="POST"
                                            class="inline-block" onsubmit="return confirm('Delete poll?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $polls->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>