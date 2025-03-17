@props(['id', 'maxWidth', 'title', 'zIndex', 'closeModal','bg','text_font'])

@php
$id = $id ?? md5($attributes->wire('model'));

$maxWidth = [
'sm' => 'sm:max-w-sm',
'md' => 'sm:max-w-md',
'lg' => 'sm:max-w-lg',
'xl' => 'sm:max-w-xl',
'2xl' => 'sm:max-w-2xl',
'4xl' => 'sm:max-w-4xl',
'6xl' => 'sm:max-w-6xl',
][$maxWidth ?? '2xl'];
$bg = $bg ?? 'bg-primary';
$text_font = $text_font ?? 'text-xl font-semibold text-white font-prompt';
@endphp

<div x-data="{ show: @entangle($attributes->wire('model')) }" x-on:close.stop="show = false"
    x-on:keydown.escape.window="show = false" x-show="show" id="{{ $id }}"
    class="fixed inset-0 z-50 px-4 py-6 overflow-y-auto jetstream-modal sm:px-0" style="display: none;">
    <div x-show="show" class="fixed inset-0 transition-all transform" x-on:click="show = false"
        x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
    </div>

    <div x-show="show"
        class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full {{ $maxWidth }} sm:mx-auto"
        x-trap.inert.noscroll="show" x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
        <div class="relative w-full {{ $maxWidth }} max-h-full">
            <!-- Modal content -->
            <div class="w-auto {{ $maxWidth }} overflow-hidden bg-white rounded-lg shadow-lg">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-3 border-b rounded-t {{$bg}} md:p-4">
                    <h3 class="{{$text_font}}">
                        {{ $title ?? ''}}
                    </h3>
                    <button type="button" x-on:click="show = false" wire:click="closeModal"
                        class="inline-flex items-center justify-center w-8 h-8 text-sm text-red-600 bg-transparent rounded-lg hover:bg-red-500 hover:text-white ms-auto dark:hover:bg-gray-600 dark:hover:text-white">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="md:p-2 sm:w-full">
                    {{ $slot }}
                </div>
            </div>
        </div>

    </div>
</div>
