<div id="loading" class="hidden font-prompt lg:block inset-99 z-[9999] flex items-center justify-center bg-black/50"
    style="display: none ; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(29, 29, 29, 0.7); color: white; padding: 15px 20px; border-radius: 15px; font-size: 16px; font-weight: bold;">
     <div class="relative flex flex-col items-center justify-center">
        <!-- Spinner ที่อยู่กลางจออย่างแท้จริง -->
        <div class="w-12 h-12 border-4 border-blue-500 rounded-full border-t-transparent animate-spin"></div>

        <!-- ข้อความที่อยู่ด้านล่าง spinner -->
        <div class="mt-4 text-center">
            <div class="text-lg font-semibold text-white font-prompt">กำลังประมวลผล...</div>
            <div class="mt-2 text-sm text-white/80 font-anuphan">โปรดรอสักครู่</div>
            <div class="mt-1 text-xs text-white/60 font-anuphan">ระบบกำลังทำงาน กรุณาอย่าปิดหน้าต่างนี้</div>
        </div>
    </div>
</div>


{{-- <div id="loading" class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/50">
    <div class="px-6 py-4 text-center text-white bg-gray-900 rounded-lg shadow-xl">
       <div class="mb-3 text-base font-semibold text-white sm:text-lg font-prompt">กำลังประมวลผล...</div>

        <div class="flex items-center justify-center gap-2 px-4 py-2 rounded-full sm:gap-3">
            <div
                class="w-6 h-6 sm:w-8 sm:h-8 border-[3px] border-blue-500 border-t-transparent rounded-full animate-spin">
            </div>
            <span class="text-sm text-white sm:text-base font-prompt">โปรดรอสักครู่</span>
        </div>

        <div class="mt-3 text-xs text-center text-white sm:text-sm font-anuphan">
            ระบบกำลังทำงาน กรุณาอย่าปิดหน้าต่างนี้
        </div>
    </div>
</div> --}}

{{-- <div  wire:loading.delay.long  class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/50">
    <div class="relative flex flex-col items-center justify-center">
        <!-- Spinner ที่อยู่กลางจออย่างแท้จริง -->
        <div class="w-12 h-12 border-4 border-blue-500 rounded-full border-t-transparent animate-spin"></div>

        <!-- ข้อความที่อยู่ด้านล่าง spinner -->
        <div class="mt-4 text-center">
            <div class="text-lg font-semibold text-white font-prompt">กำลังประมวลผล...</div>
            <div class="mt-2 text-sm text-white/80 font-anuphan">โปรดรอสักครู่</div>
            <div class="mt-1 text-xs text-white/60">ระบบกำลังทำงาน กรุณาอย่าปิดหน้าต่างนี้</div>
        </div>
    </div>
</div> --}}
