<div>
    <!-- Approval Modal -->
    <div x-data="{ open: false }" x-show="open" @open-approval-modal.window="open = true" @close-approval-modal.window="open = false" class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="px-4 pt-5 pb-4 bg-white sm:p-6 sm:pb-4">
                    <h3 class="mb-4 text-lg font-medium leading-6 text-gray-900">
                        {{ $action == 'approve' ? 'อนุมัติคำขอลางาน' : 'ปฏิเสธคำขอลางาน' }}
                    </h3>

                    @if($action == 'reject')
                        <div class="mb-4">
                            <label for="rejectionReason" class="block text-sm font-medium text-gray-700">เหตุผลในการปฏิเสธ</label>
                            <textarea wire:model="rejectionReason" id="rejectionReason" rows="3" class="block w-full mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                            @error('rejectionReason') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>
                    @else
                        <p class="text-sm text-gray-500">คุณแน่ใจว่าต้องการอนุมัติคำขอลางานนี้?</p>
                    @endif
                </div>

                <div class="px-4 py-3 bg-gray-50 sm:px-6 sm:flex sm:flex-row-reverse">
                    @if($action == 'approve')
                        <button wire:click="approveRequest" type="button" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-green-600 border border-transparent rounded-md shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm">
                            อนุมัติ
                        </button>
                    @else
                        <button wire:click="rejectRequest" type="button" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-red-600 border border-transparent rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                            ปฏิเสธ
                        </button>
                    @endif

                    <button @click="$dispatch('close-approval-modal')" type="button" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        ยกเลิก
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
