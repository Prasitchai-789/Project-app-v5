<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายเทคโนโลยีสารสนเทศ', 'title' => 'แบบฟอร์มสื่อการเรียนรู้'])

    <div class="p-6 bg-white rounded-lg shadow-md">
        <form class="form " wire:submit.prevent="saveVideo" id="myFormVideo">
            <div class="grid grid-cols-1 gap-4 mb-3 md:grid-cols-2 font-anuphan">
                <div class="">
                    <label for="title" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                        สื่อการเรียนรู้
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="text-xl ph ph-subtitles"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="title" name="title" wire:model="title" />
                        @error('title') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="">
                    <label for="embed_id" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                        ลิงค์วิดีโอ
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="text-xl ph ph-link"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="embed_id" name="embed_id" wire:model="embed_id" />
                        @error('embed_id') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="">
                    <label for="thumbnail_url"
                        class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                        แหล่งที่มาวิดีโอ
                    </label>

                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="text-xl ph ph-link"></i>
                        </div>
                        <select type="text"
                            class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="thumbnail_url" name="thumbnail_url" wire:model="thumbnail_url" required>
                            <option selected value="">เลือก...</option>
                                <option value="youtube">Youtube</option>
                                <option value="google">Google Drive</option>
                        </select>
                    </div>
                </div>

            </div>

            <div class="grid grid-cols-1 gap-4 mb-3 md:grid-cols-1 font-anuphan">
                <div class="">
                    <label for="description" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                        รายละเอียด
                    </label>
                    <textarea wire:model="description" id="description" rows="3"
                        class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    @error('description') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 m-2 md:grid-cols-1 font-anuphan">
                <div class="flex items-center justify-end px-4 py-3 gap-x-2 border-default-200">
                    <button type="submit"
                        class="text-white btn bg-blue-600 hover:bg-blue-700 focus:ring-blue-500 focus:ring-offset-blue-200 font-semibold rounded-lg text-sm px-5 py-2.5 focus:outline-none focus:ring-2 focus:ring-offset-2">
                        {{ 'บันทึก' }}
                    </button>
                </div>
            </div>
        </form>

        @if (session()->has('message'))
        <div class="p-4 mt-4 text-green-700 bg-green-100 border border-green-400 rounded">
            {{ session('message') }}
        </div>
        @endif
    </div>

</div>
