<div>
    <div class="flex flex-col gap-8 lg:flex-row">
        <!-- Main Video Section -->
        <div class="lg:w-2/3">
            <div class="overflow-hidden bg-black rounded-lg">
                <div class="aspect-w-16 aspect-h-9">
                    <iframe
                        src="https://www.youtube.com/embed/{{ $video->embed_id }}?autoplay=1"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                        class="w-full h-full"
                    ></iframe>
                </div>
            </div>

            <!-- Video Info -->
            <div class="p-6 mt-6 bg-white rounded-lg shadow-sm">
                <h1 class="mb-2 text-2xl font-bold">{{ $video->title }}</h1>
                <div class="flex items-center mb-4 text-gray-600">
                    <span>{{ number_format($video->views) }} ครั้ง</span>
                    <span class="mx-2">•</span>
                    <span>{{ $video->created_at->format('d/m/Y') }}</span>
                </div>

                <div class="flex items-center mb-6 space-x-4">
                    <div class="flex-shrink-0">
                        <img
                            src="{{ $video->user->avatar_url }}"
                            alt="{{ $video->user->name }}"
                            class="w-10 h-10 rounded-full"
                        >
                    </div>
                    <div>
                        <p class="font-medium">{{ $video->user->name }}</p>
                        <p class="text-sm text-gray-500">ผู้สอน</p>
                    </div>
                    <button class="px-4 py-2 ml-auto text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                        ติดตาม
                    </button>
                </div>

                <div class="prose max-w-none">
                    {!! nl2br(e($video->description)) !!}
                </div>
            </div>
        </div>

        <!-- Related Videos -->
        <div class="lg:w-1/3">
            <h2 class="mb-4 text-xl font-bold">วิดีโอที่เกี่ยวข้อง</h2>
            <div class="space-y-4">
                @foreach($relatedVideos as $video)
                    <a href="{{ route('videos.show', $video->id) }}" class="block">
                        <div class="flex gap-3">
                            <div class="relative flex-shrink-0 w-40 h-24 overflow-hidden bg-gray-200 rounded-lg">
                                <img
                                    src="{{ $video->thumbnail_url }}"
                                    alt="{{ $video->title }}"
                                    class="object-cover w-full h-full"
                                >
                                <div class="absolute px-1 text-xs text-white bg-black rounded bottom-1 right-1 bg-opacity-70">
                                    {{ $video->duration }}
                                </div>
                            </div>
                            <div>
                                <h3 class="font-medium line-clamp-2">{{ $video->title }}</h3>
                                <p class="text-sm text-gray-600">{{ $video->user->name }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ number_format($video->views) }} ครั้ง • {{ $video->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
