<div class="mb-12">
    @include('layouts.root/page-title', ['subtitle' => 'สื่อการเรียนรู้', 'title' => 'กฎระเบียบบริษัท'])
    <!-- Search Bar -->
    {{-- <div class="mb-8">
        <input type="text" wire:model.debounce.500ms="search" placeholder="ค้นหาวิดีโอ..."
            class="w-full px-4 py-2 border border-gray-300 rounded-lg md:w-1/2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
    </div> --}}


    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 font-anuphan">
        <div class="overflow-hidden transition-shadow duration-300 bg-white rounded-lg shadow-md hover:shadow-lg">
            <video controls class="w-full rounded shadow max-h-96">
                <source src="{{ asset('storage/videos/hre_1.mp4') }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <div class="p-4">
                <h3 class="mb-1 text-lg font-semibold line-clamp-2">กฎระเบียบบริษัท</h3>
                <p class="text-sm text-gray-600 line-clamp-2">ฝ่ายทรัพยากรบุคคล</p>
                <div class="flex items-center mt-2 text-sm text-gray-500">
                    <span>6 มิถุนายน 2025</span>
                </div>
            </div>
        </div>
        <div class="overflow-hidden transition-shadow duration-300 bg-white rounded-lg shadow-md hover:shadow-lg">
            <video controls class="w-full rounded shadow max-h-96">
                <source src="{{ asset('storage/videos/hre_2.mp4') }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <div class="p-4">
                <h3 class="mb-1 text-lg font-semibold line-clamp-2">วันหยุดและวันลา</h3>
                <p class="text-sm text-gray-600 line-clamp-2">ฝ่ายทรัพยากรบุคคล</p>
                <div class="flex items-center mt-2 text-sm text-gray-500">
                    <span>6 มิถุนายน 2025</span>
                </div>
            </div>
        </div>
        <div class="overflow-hidden transition-shadow duration-300 bg-white rounded-lg shadow-md hover:shadow-lg">
            <video controls class="w-full rounded shadow max-h-96">
                <source src="{{ asset('storage/videos/hre_3.mp4') }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <div class="p-4">
                <h3 class="mb-1 text-lg font-semibold line-clamp-2">วินัย และบทลงโทษ</h3>
                <p class="text-sm text-gray-600 line-clamp-2">ฝ่ายทรัพยากรบุคคล</p>
                <div class="flex items-center mt-2 text-sm text-gray-500">
                    <span>6 มิถุนายน 2025</span>
                </div>
            </div>
        </div>
        <div class="overflow-hidden transition-shadow duration-300 bg-white rounded-lg shadow-md hover:shadow-lg">
            <video controls class="w-full rounded shadow max-h-96">
                <source src="{{ asset('storage/videos/hre_4.mp4') }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <div class="p-4">
                <h3 class="mb-1 text-lg font-semibold line-clamp-2">สิทธิวันลา และสวัสดิการ</h3>
                <p class="text-sm text-gray-600 line-clamp-2">ฝ่ายทรัพยากรบุคคล</p>
                <div class="flex items-center mt-2 text-sm text-gray-500">
                    <span>6 มิถุนายน 2025</span>
                </div>
            </div>
        </div>
        <div class="overflow-hidden transition-shadow duration-300 bg-white rounded-lg shadow-md hover:shadow-lg">
            <video controls class="w-full rounded shadow max-h-96">
                <source src="{{ asset('storage/videos/hre_5.mp4') }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <div class="p-4">
                <h3 class="mb-1 text-lg font-semibold line-clamp-2">สิทธิประกันสังคม</h3>
                <p class="text-sm text-gray-600 line-clamp-2">ฝ่ายทรัพยากรบุคคล</p>
                <div class="flex items-center mt-2 text-sm text-gray-500">
                    <span>6 มิถุนายน 2025</span>
                </div>
            </div>
        </div>
        <div class="overflow-hidden transition-shadow duration-300 bg-white rounded-lg shadow-md hover:shadow-lg">
            <video controls class="w-full rounded shadow max-h-96">
                <source src="{{ asset('storage/videos/safety_1.mp4') }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <div class="p-4">
                <h3 class="mb-1 text-lg font-semibold line-clamp-2">ความปลอดภัยในการทำงาน</h3>
                <p class="text-sm text-gray-600 line-clamp-2">ฝ่ายแผนพัฒนาคุณภาพ</p>
                <div class="flex items-center mt-2 text-sm text-gray-500">
                    <span>6 มิถุนายน 2025</span>
                </div>
            </div>
        </div>
        {{-- <div class="overflow-hidden transition-shadow duration-300 bg-white rounded-lg shadow-md hover:shadow-lg">
            <iframe width="100%" height="250" src="https://www.youtube.com/embed/otYhTmCYHc0?si=-oRTTuc2DVqML7Bh"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            <div class="p-4">
                <h3 class="mb-1 text-lg font-semibold line-clamp-2">title</h3>
                <p class="text-sm text-gray-600 line-clamp-2">รายละเอียด</p>
                <div class="flex items-center mt-2 text-sm text-gray-500">
                    <span>เมื่อ 2 สัปดาห์ที่แล้ว</span>
                </div>
            </div>
        </div> --}}
    </div>



</div>
