<div>
    @include('layouts.root/page-title', ['subtitle' => 'ผลิตและวิศวกรรม', 'title' => 'รายการเครื่องจักร'])

    <div class="card">
        <!-- Table -->
        <div class="">
            <div class="overflow-x-auto rounded-lg font-anuphan">
                <table class="w-full border border-collapse">
                    <thead class="text-center text-white bg-green-600">
                        <tr class="font-prompt">
                            <th class="p-4">
                                ลำดับ
                            </th>
                            <th>
                                ชื่อเครื่องจักร
                            </th>
                            <th>
                                หมายเลขเครื่อง
                            </th>
                            <th>
                                เลขทะเบียน
                            </th>
                            <th class="min-w-[50px] max-w-[60px]">
                                ลักษณะงานที่ใช้
                            </th>
                            <th>
                                หน่วยงาน
                            </th>
                            <th>
                                สถานะ
                            </th>
                            <th>
                                เริ่มใช้งาน
                            </th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($machineries as $machinery)
                        <tr class="bg-white border font-anuphan hover:bg-gray-100 hover:text-blue-500 ">
                            <td class="p-3.5 text-center min-w-[60px] max-w-[70px] truncate">{{
                                ($machineries->firstItem() + $loop->index) }}</td>
                            <td class="">{{ $machinery->name_machinery }} </td>
                            <td class="text-center">{{ $machinery->number_machinery }}</td>
                            <td class="min-w-[60px] max-w-[80px] truncate text-center">{{ $machinery->register_machinery
                                }}</td>
                            <td class="text-start">{{ $machinery->job_machinery }}</td>
                            <td class="text-start">{{ $machinery->agency_machinery }}</td>

                            <td class="text-center">
                                @if ($machinery->status_machinery == 1)
                                <span
                                    class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-green-100 text-green-800 min-w-[80px] max-w-[80px]">
                                    <span class="w-1.5 h-1.5 inline-block bg-green-400 rounded-full"></span>
                                    ใช้งาน
                                </span>
                                @else
                                <span
                                    class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-red-100 text-red-800 min-w-[80px] max-w-[80px]">
                                    <span class="w-1.5 h-1.5 inline-block bg-red-400 rounded-full"></span>
                                    ซ่อม
                                </span>
                                @endif
                            </td>
                            <td class="text-center">@if ($machinery->start_machinery)
                                {{ \Carbon\Carbon::parse($machinery->start_machinery)->translatedFormat('j F Y') }}
                                @else
                                ไม่ระบุวันที่
                                @endif</td>
                            <td class="min-w-[90px] max-w-[90px]  flex items-center justify-end mt-2">
                                <a href="{{ route('machinery.report', ['machineryId' => $machinery->id]) }}">
                                    <i class="me-4 fa-regular fa-eye text-primary hover:text-blue-700 hover:scale-110"
                                        style="font-size: 16px; vertical-align: middle;"></i>
                                </a>
                                <a href="javascript:void(0)" wire:click='confirmEdit({{ $machinery->id }})'>
                                    <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                        style="font-size: 16px; vertical-align: middle;"></i>
                                </a>
                                <a href="javascript:void(0)" wire:click='confirmDelete({{ $machinery->id }})'>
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
        <!-- ตัวแบ่งหน้า -->
        <div class="flex mt-4">
            {{ $machineries->links('vendor.livewire.custom-pagination') ?? '' }}
        </div>
    </div>

</div>
