<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายเทคโนโลยีสารสนเทศ', 'title' => 'license Windows'])
     <div class="flex items-center gap-2 mb-2 md:justify-end">
        <button type="button"
            class="w-full px-6 py-2 font-semibold text-white transition duration-200 ease-in-out rounded-lg shadow-md bg-gradient-to-r from-blue-700 to-blue-800 hover:bg-blue-600 md:w-auto"
            wire:click="openModal" @click="show = true">
            CREATE
        </button>
    </div>
    <div class="card">
        <!-- Table -->
        <div class="">
            <div class="overflow-x-auto rounded-lg font-anuphan">
                <table class="w-full border border-collapse">
                    <thead class="text-center text-white bg-gradient-to-r from-blue-700 to-blue-800">
                        <tr class="font-anuphan">
                            <th class="p-4">
                                ลำดับ
                            </th>
                            <th>
                                Operating System
                            </th>
                            <th>
                                Licensed
                            </th>
                            <th>
                                Type
                            </th>
                            <th>
                                Date Buy
                            </th>
                            <th>
                                Status
                            </th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($wins as $win)
                        <tr class="bg-white border font-anuphan hover:bg-gray-100 hover:text-blue-500 ">
                            <td class="p-3.5 text-center">{{
                                ($wins->firstItem() + $loop->index) }}
                            </td>
                            <td class="text-center">{{ $win->version }} </td>
                            <td class="text-center">{{ $win->licensed }}</td>
                            <td class="text-start">{{ $win->type }}</td>

                            <td class="text-center">
                                @if ($win->buy)
                                {{ \Carbon\Carbon::parse($win->buy)->translatedFormat('j F Y') }}
                                @else
                                ไม่ระบุวันที่
                                @endif
                            </td>

                            <td class="text-center">
                                @if ($win->status == 1)
                                <span
                                    class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-green-100 text-green-800 min-w-[80px] max-w-[80px]">
                                    <span class="w-1.5 h-1.5 inline-block bg-green-400 rounded-full"></span>
                                    ว่าง
                                </span>
                                @else
                                <span
                                    class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-blue-100 text-blue-800 min-w-[80px] max-w-[80px]">
                                    <span class="w-1.5 h-1.5 inline-block bg-blue-400 rounded-full"></span>
                                    ใช้งาน
                                </span>
                                @endif
                            </td>

                            <td class="min-w-[90px] max-w-[90px]  flex items-center justify-end mt-2">
                                <a href="{{ route('machinery.report', ['machineryId' => $win->id]) }}">
                                    <i class="me-4 fa-regular fa-eye text-primary hover:text-blue-700 hover:scale-110"
                                        style="font-size: 16px; vertical-align: middle;"></i>
                                </a>
                                <a href="javascript:void(0)" wire:click='confirmEdit({{ $win->id }})'>
                                    <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                        style="font-size: 16px; vertical-align: middle;"></i>
                                </a>
                                <a href="javascript:void(0)" wire:click='confirmDelete({{ $win->id }})'>
                                    <i class="fa-regular fa-trash-can text-danger hover:text-red-700 hover:scale-110"
                                        style="font-size: 16px; vertical-align: middle;"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
        <!-- End Table -->
        <div class="flex m-3">
            {{ $wins->links('vendor.livewire.custom-pagination') ?? '' }}
        </div>
    </div>
</div>
