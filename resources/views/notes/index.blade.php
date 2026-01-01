<x-app-layout>

   <div class=" max-w-4xl mx-auto py-12 pd-4 m-12 mt-0">
        <x-alert-success class=" flex max-w-4xl mx-auto mt-4 ">{{ session('success') }}</x-alert-success>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(request()->routeIs('notes.index'))
            <x-link-button href="{{ route('notes.create') }}">
                + New Note
            </x-link-button>
            @endif
        </div>
        <div class=" mx-auto sm:px-6 lg:px-8 mt-6 bg-white space-y-4 shadow-sm rounded-lg p-6">
                    @forelse($notes as $note)
                        <div class="mb-4 p-4 border sm:rounded-lg overflow-hidden hover:shadow-sm">
                            <a 
                            @if(request()->routeIs('notes.index'))
                            href="{{ route('notes.show', $note) }}" 
                            @else
                            href="{{ route('trashed.show', $note) }}" 
                            @endif
                            class=" hover:underline text-xl font-bold mb-2 text-indigo-600">{{ $note->title }}</a>
                            <p class="text-gray-700">{{ Str::limit($note->text, 100, "...") }}</p>
                            <div>@if($note->notebook!=null)
                            <p class=" block text-sm rounded mt-4 opacity-70">Notebook: <strong class=" text-green-500">{{ $note->notebook->name }}</strong></p>
                            @else
                            <p class=" block text-sm text-red-500 mt-4 opacity-70"><strong>No Notebook</strong></p>
                            @endif
                            </div>
                            <div class="flex gap-9 flex-auto">
                            <span class=" block text-sm text-gray-500 mt-4 opacity-70">Created: {{ $note->created_at->diffForHumans() }}</span>
                            <span class=" block text-sm text-gray-500 mt-4 opacity-70">Last updated: {{ $note->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500">No notes available.</p>
                    @endforelse
                    

        </div>
    </div>
</x-app-layout>
