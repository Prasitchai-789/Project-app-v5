<!-- Topbar Start -->
<nav class="fixed top-0 z-50 w-full bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700">
    <div class="px-3 py-3 lg:px-5 lg:pl-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center justify-start rtl:justify-end">
                <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar"
                    type="button"
                    class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path clip-rule="evenodd" fill-rule="evenodd"
                            d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
                        </path>
                    </svg>
                </button>
                <a href="https://phetkasemfoundation.or.th/" class="flex ms-2 md:me-24">
                    <img src="/images/phetkasem_logo.png" alt="logo" class="flex h-8">
                    <span
                        class="self-center ml-4 text-xl font-semibold text-red-700 sm:text-2xl whitespace-nowrap">PHETKASEM FOUNDATION</span>
                </a>
            </div>
            <div class="flex items-center">
                <div class="flex items-center ms-3">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button type="button"
                                class="flex text-sm bg-gray-800 rounded-full focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600">
                                <span class="sr-only">Open user menu</span>
                                @isset($employee)
                                <img class="w-8 h-8 rounded-full"
                                    src="{{ $employee->Image ? asset('storage/'.$employee->Image) : asset('images/users/avatar-7.jpg') }}"
                                    alt="user photo">
                                @else
                                <img class="w-8 h-8 rounded-full" src="{{ asset('images/users/avatar-7.jpg') }}"
                                    alt="user photo">
                                @endisset
                            </button>
                        </x-slot>


                        <x-slot name="content">
                            <div class="px-4 py-3" role="none">
                                <div class="text-sm text-blue-900"
                                    x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name"
                                    x-on:profile-updated.window="name = $event.detail.name"></div>

                                <div x-data="{{ json_encode(['name' => auth()->user()->email]) }}" x-text="name"
                                    x-on:profile-updated.window="name = $event.detail.name"></div>

                            </div>
                            <hr>
                            <x-dropdown-link>
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <button wire:click="logout" class="w-full text-start">
                                <x-dropdown-link>
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </button>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>
        </div>
    </div>
</nav>
<!-- Topbar End -->
