<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Experiences') }}
            </h2>
            <a class="bg-amber-500 text-white px-2 py-1 rounded hover:bg-amber-600 duration-300"
                href="{{ route('experiences.create') }}">{{ __('Add New Experience') }}</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div
                        class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
                        <table class="w-full text-sm text-left rtl:text-right text-body">
                            <thead
                                class="text-sm text-body text-black font-bold bg-neutral-secondary-soft border-b rounded-base border-default">
                                <tr>
                                    <th scope="col" class="px-6 py-3 font-medium">ID</th>
                                    <th scope="col" class="px-6 py-3 font-medium">Title</th>
                                    <th scope="col" class="px-6 py-3 font-medium">Company</th>
                                    <th scope="col" class="px-6 py-3 font-medium">Location</th>
                                    <th scope="col" class="px-6 py-3 font-medium">Start Date</th>
                                    <th scope="col" class="px-6 py-3 font-medium">End Date</th>
                                    <th scope="col" class="px-6 py-3 font-medium">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($experiences as $experience)
                                    <tr class="bg-neutral-primary border-b border-default">
                                        <td class="px-6 py-4">{{ $experience->id }}</td>
                                        <td scope="row" class="px-6 py-4 text-heading whitespace-nowrap font-bold">
                                            {{ $experience->title }}</td>
                                        <td class="px-6 py-4">{{ $experience->company }}</td>
                                        <td class="px-6 py-4">{{ $experience->location }}</td>
                                        <td class="px-6 py-4">{{ $experience->start_date }}</td>
                                        <td class="px-6 py-4">{{ $experience->end_date }}</td>
                                        <td class="px-6 py-4">
                                            <a class="bg-teal-500 text-white px-2 py-1 rounded hover:bg-teal-600 duration-300"
                                                href="{{ route('experiences.edit', $experience->id) }}">Edit</a>
                                            <form class="inline"
                                                action="{{ route('experiences.destroy', $experience->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('delete')
                                                <button onclick="return confirm('Are You Sure?')"
                                                    class="bg-red-500 text-white px-2 py-0.5 rounded hover:bg-red-600 duration-300">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
