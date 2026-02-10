<div class="p-6">
    <div class="mb-4">
        <input wire:model.live="search" type="text" class="w-full border-gray-300 rounded p-2" placeholder="Cari alat...">
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('message') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($tools as $tool)
            <div class="border rounded p-4 shadow">
                <h3 class="font-bold text-lg">{{ $tool->name }}</h3>
                <p class="text-gray-600">{{ $tool->description }}</p>
                <div class="mt-4 flex justify-between items-center">
                    <span class="font-bold">Stok: {{ $tool->stock }}</span>
                    @if($tool->stock > 0)
                        <button wire:click="borrow({{ $tool->id }})" class="bg-blue-600 text-white px-4 py-2 rounded">Pinjam</button>
                    @else
                        <button disabled class="bg-gray-300 text-gray-500 px-4 py-2 rounded">Habis</button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>