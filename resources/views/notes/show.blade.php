<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 text-center h-1 leading-tight">
            {{ !$note->trashed() ? 'Notes' : 'Trash' }}
        </h2>
    </x-slot>
    <div class="py-12 pd-4 m-12 mt-0">
               <x-alert-success>{{ session('success') }}</x-alert-success>
               @if(!$note->trashed())
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 mt-6 bg-white space-y-4 shadow-sm rounded-lg p-6">

                         <div class="flex items-center justify-between mb-4">
                            <div>
                                 <x-link-button href="{{ route('notes.index') }}" class="mr-4 bg-gray-600 hover:bg-gray-700 focus:ring-gray-500">
                                   Back to Notes
                                 </x-link-button>
                             </div>
                             <div class="flex gap-4">
                                 <x-link-button href="{{ route('notes.edit', $note) }}" class="mr-4 bg-blue-600 hover:bg-blue-700 focus:ring-blue-500">
                                     Edit Note
                                 </x-link-button>
                                 <form action="{{ route('notes.destroy', $note) }}" method="post">
                                     @method('delete')
                                     @csrf
                                     <x-primary-button type="submit" class="mr-4 bg-red-600 hover:bg-red-700 focus:ring-red-500" 
                                     onclick="return confirm('Are you sure you want to move this note to the trash?')">
                                         Move To Trash
                                     </x-primary-button>
                                 </form>
                             </div>
                        </div>
                        <div class="mb-4 p-4 border sm:rounded-lg overflow-hidden hover:shadow-sm">
                            <h2 class=" hover:underline text-xl text-indigo-600 font-bold mb-2">{{ $note->title }}</h2>
                            <p class="mt-4 whitespace-pre-wrap text-gray-700">{{ $note->text }}</p>
                            @if($note->notebook!=null)
                            <p class=" block text-sm text-gray-500 mt-4 opacity-70">Notebook: {{ $note->notebook->name }}</p>
                            @else
                            <p class=" block text-sm text-gray-500 mt-4 opacity-70">No Notebook</p>
                            @endif
                        </div>
                        <div class=" flex gap-4 mb-2 text-sm text-gray-500 opacity-70">
                            <p><strong>Created:</strong> {{ $note->created_at->diffForHumans() }}</p>
                            <p><strong>Last Updated:</strong> {{ $note->updated_at->diffForHumans() }}</p>
                        </div>
                </div>
                @else
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 mt-6 bg-white space-y-4 shadow-sm rounded-lg p-6">

                         <div class="flex items-center justify-between mb-4">
                            <div>
                                 <x-link-button href="{{ route('trashed.index') }}" class="mr-4 bg-gray-600 hover:bg-gray-700 focus:ring-gray-500">
                                   Back to Trash
                                 </x-link-button>
                             </div>
                             <div class="flex gap-4">
                                <form action="{{ route('trashed.update', $note) }}" method="post">
                                    @method('put')
                                    @csrf
                                <x-primary-button>Restore Note</x-primary-button>
                                </form>
                                  <form action="{{ route('trashed.destroy', $note) }}" method="post">
                                     @method('delete')
                                     @csrf
                                     <x-primary-button class="mr-4 bg-red-600 hover:bg-red-700 focus:ring-red-500" 
                                     onclick="return confirm('Are you sure you want to delete this permanently? This Action can not be Un-done!!?')">
                                         Delete forever
                                     </x-primary-button>
                                 </form>
                             </div>
                        </div>
                        <div class="mb-4 p-4 border sm:rounded-lg overflow-hidden hover:shadow-sm">
                            <h2 class=" hover:underline text-xl text-indigo-600 font-bold mb-2">{{ $note->title }}</h2>
                            <p class="mt-4 whitespace-pre-wrap text-gray-700">{{ $note->text }}</p>
                            @if($note->notebook!=null)
                            <p class=" block text-sm text-gray-500 mt-4 opacity-70">Notebook: {{ $note->notebook->name }}</p>
                            @else
                            <p class=" block text-sm text-gray-500 mt-4 opacity-70">No Notebook</p>
                            @endif
                        </div>
                        <div class=" flex gap-4 mb-2 text-sm text-gray-500 opacity-70">
                            <p><strong>Deleted:</strong> {{ $note->deleted_at->diffForHumans() }}</p>
                        </div>
                </div>
                @endif
    </div>
</x-app-layout>
