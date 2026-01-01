<x-app-layout>
   <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            NOTEBOOKS
        </h2>
   </x-slot>
    <div class="py-12 pd-4 m-12 mt-0">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-link-button href="{{ route('notebooks.create') }}">
                + New Notebooks
            </x-link-button>
        </div>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6 bg-white space-y-4 shadow-sm rounded-lg p-6">
                    @forelse($notebooks as $notebook)
                        <div class="mb-4 p-4 border sm:rounded-lg overflow-hidden hover:shadow-sm max-w-100">
                            <h2 class=" hover:underline text-indigo-600 text-lg font-bold mb-2">
                                {{ $notebook->name }}
                            </h2>
                           </div>
                    @empty
                        <p class="text-gray-500">No notebooks available.</p>
                    @endforelse
                </div>
    </div>
</x-app-layout>
