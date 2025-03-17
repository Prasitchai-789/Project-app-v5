<div class="flex flex-col items-center min-h-screen p-4 bg-gray-100">
    <!-- Modal เลือกกะทำงาน -->
    <x-modal title="เลือกกะทำงาน" wire:model="showModal" maxWidth="lg" zIndex="20" closeModal="closeModal"
        bg="bg-blue-500">
        <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-1 font-anuphan">
            <div class="mb-4">
                <select class="w-full p-2 border rounded-md" id="CTID" name="CTID" wire:model="CTID"
                    wire:change="setSelectShift()">
                    <option value="">เลือกกะ</option>
                    @foreach ($shifts as $shift)
                    <option value="{{ $shift->CTID }}">
                        {{ $shift->CTShift }} กะ {{ $shift->CTGroupWork }} เริ่มงาน {{ date('H:i',
                        strtotime($shift->CTTimeStart)) }} น.
                        วันที่ {{ date('d/m/Y', strtotime($shift->CTDateStart)) }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- ปุ่ม submit -->
        <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">
            <button type="button" class="text-white bg-blue-500 btn" wire:click="closeModal">
                ตกลง
            </button>
        </div>
    </x-modal>
    <!-- End Model ADD  -->

    <div class="w-full max-w-sm p-4 mt-6 text-center bg-white rounded-lg shadow-lg font-anuphan">
        <p class="text-2xl font-semibold text-gray-800">รายละเอียด</p>
        <p class="text-xl font-semibold text-gray-600">กะ : <span class="text-2xl font-bold text-blue-600">{{$CTGroupWork}}</span></p>
        <p class="text-lg font-semibold text-gray-600">เริ่มงาน : {{ date('H:i', strtotime($CTTimeStart)) }} - {{
            date('H:i', strtotime($CTTimeEnd)) }} น.</p>
        <p class="text-lg font-semibold text-gray-600">วันที่ :
            {{\Carbon\Carbon::parse($CTDateStart)->locale('th')->translatedFormat('d F Y')}}</p>
    </div>
    <!-- แสดงผลการนับ -->
    <div class="w-full max-w-sm p-2 mt-2 text-center bg-white rounded-lg shadow-lg">
        <h1 class="p-4 font-bold leading-none text-gray-900 bg-gray-50 text-9xl">{{ $count }}</h1>
        <!-- ปุ่มเพิ่ม/ลดค่า -->
        <div class="flex flex-col items-center gap-4 mt-6">
            <button wire:click="increment"
                class="flex items-center justify-center w-40 h-40 text-5xl text-white bg-blue-500 rounded-full shadow-lg">
                <i class="fas fa-plus"></i>
            </button>
            <button wire:click="decrement"
                class="flex items-center justify-center w-40 h-12 mb-6 text-2xl text-white bg-red-500 rounded-md shadow-lg">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>


</div>
