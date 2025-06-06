<div class="mb-12">
    @include('layouts.root/page-title', ['subtitle' => 'สื่อการเรียนรู้', 'title' => 'การจัดการสวนปาล์ม'])
    <!-- Search Bar -->
    {{-- <div class="mb-8">
        <input type="text" wire:model.debounce.500ms="search" placeholder="ค้นหาวิดีโอ..."
            class="w-full px-4 py-2 border border-gray-300 rounded-lg md:w-1/2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
    </div> --}}


    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 font-anuphan">
        @foreach ($videos as $video)
        @if ($video->thumbnail_url == 'youtube')
        <div class="overflow-hidden transition-shadow duration-300 bg-white rounded-lg shadow-md hover:shadow-lg">
            <iframe width="100%" height="250" src="https://www.youtube.com/embed/{{ $video->embed_id }}"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            <div class="p-4">
                <h3 class="mb-1 text-lg font-semibold line-clamp-2">{{ $video->title }}</h3>
                <p class="text-sm text-gray-600 line-clamp-2">{{ $video->description }}</p>
                <div class="flex items-center mt-2 text-sm text-gray-500">
                    <span>เมื่อ {{ $video->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
        @endif
        @endforeach
    </div>


</div>
