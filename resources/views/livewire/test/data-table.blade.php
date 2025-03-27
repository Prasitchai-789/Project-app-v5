<div>
    <!-- Search Input -->
    <div class="flex mb-4 space-x-2">
        <input type="text" wire:model.defer="searchInput" placeholder="ค้นหา..."
            class="w-full p-2 border rounded shadow">
        <button wire:click="search"
            class="px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-600">
            ค้นหา
        </button>
    </div>

    <!-- Data Table -->
    <table class="min-w-full bg-white border border-gray-300 rounded-lg">
        <thead>
            <tr class="bg-gray-200">
                <th wire:click="sortBy('id')" class="p-2 cursor-pointer">ID</th>
                <th wire:click="sortBy('name')" class="p-2 cursor-pointer">ชื่อ</th>
                <th wire:click="sortBy('email')" class="p-2 cursor-pointer">อีเมล</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr class="border-b">
                    <td class="p-2">{{ $user->id }}</td>
                    <td class="p-2">{{ $user->name }}</td>
                    <td class="p-2">{{ $user->email }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $users->links() }}
    </div>



    
</div>
