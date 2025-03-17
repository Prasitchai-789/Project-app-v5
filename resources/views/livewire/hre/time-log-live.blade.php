<div>
    <div class="container p-6 mx-auto">
        <h1 class="text-2xl font-bold">Time Clock</h1>

        @if (session()->has('message'))
            <div class="p-4 mb-4 text-white bg-green-500">{{ session('message') }}</div>
        @endif
        @if (session()->has('error'))
            <div class="p-4 mb-4 text-white bg-red-500">{{ session('error') }}</div>
        @endif

        <div class="space-y-4">
            <div class="flex items-center space-x-4">
                <input type="text" wire:model="location" class="w-full p-2 border" placeholder="Location" />
                <input type="file" wire:model="faceImage" class="p-2 border" />
            </div>

            @error('location') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
            @error('faceImage') <span class="text-sm text-red-500">{{ $message }}</span> @enderror

            <div class="flex mt-4 space-x-4">
                <button wire:click="checkIn" class="p-2 text-white bg-blue-500 rounded">Clock In</button>
                <button wire:click="checkOut" class="p-2 text-white bg-red-500 rounded">Clock Out</button>
            </div>
        </div>
    </div>

    <div>
        <h2>Your Location:</h2>
        <p>{{ $location ?? 'Location not available' }}</p>
    </div>

</div>
