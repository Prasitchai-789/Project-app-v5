<!-- Start Sidebar -->
<aside id="logo-sidebar"
    class="fixed top-0 left-0 z-40 w-64 h-full overflow-y-auto transition-transform -translate-x-full bg-gradient-to-b from-red-600 to-red-800 pt-14 w-sidenav min-w-sidenav sm:translate-x-0">
    <div class="flex flex-col h-full">
        <div class="p-4 h-[calc(100%-theme('spacing.topbar'))] flex-grow">
            <!-- Menu -->
            <ul class="flex flex-col w-full gap-1 admin-menu hs-accordion-group">
                <li class="px-3 py-2 text-sm font-medium text-yellow-500">Apps</li>

                <li class="menu-item">
                    <a class="group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5"
                        href="{{ route('home') }}">
                        <i class="text-3xl i-ph-gauge-duotone"></i>
                        Welcome
                    </a>
                </li>

                @can('view user')
                <li class="px-3 py-2 text-sm font-medium text-yellow-500 font-prompt">ผู้ใช้</li>
                <li class="menu-item hs-accordion">
                    <a href="javascript:void(0)"
                        class="hs-accordion-toggle group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5 hs-accordion-active:bg-default-100/5 hs-accordion-active:text-default-100">
                        <span class="text-2xl fa-solid fa-circle-user"></span>
                        <span class="menu-text font-anuphan"> แบบฟอร์ม </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div id="sidenavLevel"
                        class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300 font-prompt">
                        <ul class="mt-1 space-y-1">
                            <li class="menu-item">
                                <a href="{{ route('car-request') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">ขออนุญาตใช้รถ</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="menu-item hs-accordion">
                    <a href="javascript:void(0)"
                        class="hs-accordion-toggle group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5 hs-accordion-active:bg-default-100/5 hs-accordion-active:text-default-100">
                        <span class="text-3xl ph ph-chalkboard-teacher"></span>
                        <span class="menu-text font-anuphan"> สื่อการเรียนรู้ </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div id="sidenavLevel"
                        class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300 font-prompt">
                        <ul class="mt-1 space-y-1">
                            <li class="menu-item">
                                <a href="{{ route('learning') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">กฎระเบียบบริษัท</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('learning.palm') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">การจัดการสวนปาล์ม</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endcan



                <li class="px-3 py-2 text-sm font-medium text-yellow-500">Departments</li>

                @can('view user')
                <li class="menu-item hs-accordion font-prompt">
                    <a href="javascript:void(0)"
                        class="hs-accordion-toggle group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5 hs-accordion-active:bg-default-100/5 hs-accordion-active:text-default-100">
                        <span class="text-2xl fa-regular fa-address-card"></span>
                        <span class="menu-text"> ฝ่ายทรัพยากรบุคคล </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div id="sidenavLevel"
                        class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300">
                        <ul class="mt-1 space-y-1">
                            <li class="menu-item">
                                <a href="{{ route('employee') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">ข้อมูลพนักงาน</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('employee.dashboard') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">Dashboard</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endcan


                @can('view user')
                <li class="menu-item hs-accordion font-prompt">
                    <a href="javascript:void(0)"
                        class="hs-accordion-toggle group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5 hs-accordion-active:bg-default-100/5 hs-accordion-active:text-default-100">
                        <span class="text-2xl fa-solid fa-car-side"></span>
                        <span class="menu-text"> ฝ่ายยานยนต์ </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div id="sidenavLevel"
                        class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300">
                        <ul class="mt-1 space-y-1">
                            <li class="menu-item">
                                <a href="{{ route('car-request') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">ขออนุญาตใช้รถ</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('use-car') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">ข้อมูลการใช้รถ</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('car-report') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">ข้อมูลรถ</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endcan


                @can('view user')
                <li class="px-3 py-2 text-sm font-medium text-yellow-500">Permission</li>
                <li class="menu-item hs-accordion">
                    <a href="javascript:void(0)"
                        class="hs-accordion-toggle group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5 hs-accordion-active:bg-default-100/5 hs-accordion-active:text-default-100">
                        <span class="text-2xl fa-solid fa-fingerprint"></span>
                        <span class="menu-text"> Admin </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div id="sidenavLevel"
                        class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300">
                        <ul class="mt-1 space-y-1">
                            <li class="menu-item">
                                <a href="{{ url('users') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">User</span>
                                    <span
                                        class="ms-auto inline-flex items-center gap-x-1.5 py-0.5 px-2 rounded-md font-semibold text-xs bg-default-800 text-white">
                                        Hot
                                    </span>
                                </a>

                            </li>
                            <li class="menu-item">
                                <a href="{{ url('permissions') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">Permission</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ url('roles') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">Role</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endcan

            </ul>
        </div>

    </div>
</aside>
<!-- End Sidebar -->
