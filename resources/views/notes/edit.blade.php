<x-app-layout>  
    <div class="py-12 pd-4 m-12 mt-0">
       
                <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 mt-3 bg-white space-y-6 shadow-sm rounded-lg p-6">                
                        <div class="mb-4 p-4 border sm:rounded-lg overflow-hidden hover:shadow-sm max-w-2xl">
                            <h2 class="text-xl font-bold mb-2">Edit the Note</h2>
                            <form method="POST" action="{{ route('notes.update', $note) }}"> 
                                    @method('put') 
                                @csrf
                                <div class="mb-4">
                                    <label for="title" class="block text-gray-700 font-bold mb-2">Title:</label>
                                    <x-text-input type="text" placeholder="Enter note title" name="title" id="title" value='{{ old("title", $note->title) }}' class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required ></x-text-input>
                                    @error('title')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="text" class="block text-gray-700 font-bold mb-2">Text:</label>
                                    <x-textarea name="text" placeholder="Enter note text" id="text" rows="8" value='{{ old("text", $note->text) }}' class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required></x-textarea>
                                    @error('text')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
                                    @enderror
                                </div>
                                <select name="notebook_id" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value=""> Select Notebook (optional)</option>
                                    @foreach($notebooks as $notebook)
                                        <option value="{{ $notebook->id }}"
                                        @if($notebook->id == $note->notebook_id)
                                         selected 
                                         @endif    
                                        >{{ $notebook->name }}</option>
                                    @endforeach
                                </select>
                                <x-link-button href="{{ route('notes.show', $note) }}" class="mr-4">
                                    Cancel
                                </x-link-button>
                                <x-primary-button class="mt-6">Update Note</x-primary-button>
                            </form>
                        </div>
                </div>
    </div>
</x-app-layout>
