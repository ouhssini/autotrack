<div x-data="{ open: false }" class="relative">
    <img src="{{ $url }}"
         alt="{{ $name }}"
         class="w-full h-32 object-cover rounded-md shadow-sm cursor-pointer"
         @click="open = true">

    <!-- Modal -->
    <div x-show="open"
         class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50"
         x-cloak>
        <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-3/4 lg:w-1/2 p-5"
             @click.away="open = false">
            <div class="flex justify-between items-center border-b pb-2">
                <h5 class="font-semibold">{{ $name }}</h5>
                <button @click="open = false"
                        class="text-gray-500 hover:text-gray-700">&times;</button>
            </div>
            <div class="mt-4">
                <img src="{{ $url }}" alt="{{ $name }}" class="max-w-full h-auto mx-auto">
            </div>
        </div>
    </div>
</div>
