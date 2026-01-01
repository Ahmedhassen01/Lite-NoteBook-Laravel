<x-app-layout>
   <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            CREATE NOTEBOOK
        </h2>
   </x-slot>
    <div class="py-12 pd-4 m-12 mt-0">
       
                <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 mt-6 bg-white space-y-6 shadow-sm rounded-lg p-6">                
                        <div class="mb-4 p-4 border sm:rounded-lg overflow-hidden hover:shadow-sm  ">
                            <h2 class="text-xl font-bold mb-2">Create New Notebook</h2>
                            <form method="POST" action="{{ route('notebooks.store') }}">
                                @csrf
                                <div class="mb-4">
                                    <label for="name" class="block text-gray-700 font-bold mb-2">Name:</label>
                                    <x-text-input  placeholder="Enter notebook name" name="name" id="name" value='{{ old("name") }}' class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required ></x-text-input>
                                    @error('name')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
                                    @enderror
                                </div>
                                <x-link-button href="{{ route('notebooks.index') }}" class="mr-4">
                                    Cancel
                                </x-link-button>
                                <x-primary-button class="mt-6">Save Notebook</x-primary-button>
                            </form>
                        </div>
                </div>
    </div>
</x-app-layout>
