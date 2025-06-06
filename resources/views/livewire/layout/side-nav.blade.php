<!-- Start Sidebar -->
<aside id="logo-sidebar"
    class="fixed top-0 left-0 z-40 w-64 h-full h-screen overflow-y-auto transition-transform -translate-x-full pt-14 w-sidenav min-w-sidenav bg-skyline sm:translate-x-0 dark:bg-gray-800 dark:border-gray-700">
    <div class="flex flex-col h-full">
        <div class="p-4 h-[calc(100%-theme('spacing.topbar'))] flex-grow">
            <!-- Menu -->
            <ul class="flex flex-col w-full gap-1 admin-menu hs-accordion-group">
                <li class="px-3 py-2 text-sm font-medium text-default-400">Apps</li>

                <li class="menu-item">
                    <a class="group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5"
                        href="">
                        <i class="text-3xl i-ph-gauge-duotone"></i>
                        Welcome
                    </a>
                </li>

                @can('view dashboard GM')
                <li class="menu-item hs-accordion font-prompt">
                    <a href="javascript:void(0)"
                        class="hs-accordion-toggle group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5 hs-accordion-active:bg-default-100/5 hs-accordion-active:text-default-100">
                        <span class="text-2xl fa-solid fa-chart-line"></span>
                        <span class="menu-text"> Dashboard </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div id="sidenavLevel"
                        class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300">
                        <ul class="mt-1 space-y-1">
                            <li class="menu-item">
                                <a href="{{ route('table-palm') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">ตารางผลปาล์ม</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('graph-total-palm') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">กราฟรายวัน</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('graph-palm') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">กราฟรายเดือน</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('sales-invoice') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">รายงานการขายสินค้า</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('report-all') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">รายงานการผลิต</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('gl.report') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">สรุปรายรับรายจ่าย</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('dashboard.all') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">สรุป</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endcan

                @can('view ALL')
                <li class="px-3 py-2 text-sm font-medium text-default-400 font-prompt">ผู้ใช้</li>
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
                            <li class="menu-item">
                                <a href="{{ route('leave.form') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">แบบฟอร์มขอลางาน</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('leave.list') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">รายการคำขอลางาน</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('employee.leave.list') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">ข้อมูลการลา</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('overtime.request') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">บันทึก OT</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('overtime.user') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">ข้อมูลบันทึก OT</span>
                                </a>
                            </li>

                            <li class="menu-item">
                                <a href="{{ route('overtime.all') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">สรุปข้อมูล OT</span>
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
                            {{-- <li class="menu-item">
                                <a href="{{ route('learning') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">กฎระเบียบบริษัท</span>
                                </a>
                            </li> --}}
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



                <li class="px-3 py-2 text-sm font-medium text-default-400">Departments</li>
                @can('view RPO')
                <li class="menu-item hs-accordion font-prompt">
                    <a href="javascript:void(0)"
                        class="hs-accordion-toggle group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5 hs-accordion-active:bg-default-100/5 hs-accordion-active:text-default-100">
                        <span class="text-2xl fa-solid fa-cart-shopping"></span>
                        <span class="menu-text"> ฝ่ายจัดซื้อปาล์ม </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div id="sidenavLevel"
                        class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300">
                        <ul class="mt-1 space-y-1">
                            <li class="menu-item">
                                <a href="{{ route('palm-purchase') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">รับซื้อผลปาล์ม</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('sales-product') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">รายการขายสินค้า</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('palm-plan') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">แผนการรับซื้อ</span>
                                </a>
                            </li>

                            @can('delete RPO')
                            <li class="menu-item">
                                <a href="{{ route('report-palm-purchase') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">รายงานการรับซื้อ</span>
                                </a>
                            </li>
                            @endcan
                        </ul>
                    </div>
                </li>
                @endcan

                @can('view RPO')
                <li class="menu-item hs-accordion font-prompt">
                    <a href="javascript:void(0)"
                        class="hs-accordion-toggle group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5 hs-accordion-active:bg-default-100/5 hs-accordion-active:text-default-100">
                        <span class="text-2xl fa-solid fa-table-columns"></span>
                        <span class="menu-text"> รายงานฝ่ายจัดซื้อปาล์ม </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div id="sidenavLevel"
                        class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300">
                        <ul class="mt-1 space-y-1">

                            <li class="menu-item">
                                <a href="{{ route('average-price') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">ราคาเฉลี่ย</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('graph-price') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">กราฟราคา</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('report-purchase') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">รายงานการรับซื้อ</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endcan

                @can('view PRO')
                <li class="menu-item hs-accordion font-prompt">
                    <a href="javascript:void(0)"
                        class="hs-accordion-toggle group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5 hs-accordion-active:bg-default-100/5 hs-accordion-active:text-default-100">
                        <span class="text-2xl fa-solid fa-industry"></span>
                        <span class="menu-text"> ฝ่ายผลิตและวิศวกรรม </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div id="sidenavLevel"
                        class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300">
                        <ul class="mt-1 space-y-1">
                            @can('update PRO')
                            <li class="menu-item">
                                <a href="{{ route('count-production') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">บันทึกการผลิต</span>
                                </a>
                            </li>
                            @endcan
                            @can('delete PRO')
                            <li class="menu-item">
                                <a href="{{ route('production') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text"> บันทึกรายงานการผลิต</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('report-production') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">รายงานการผลิต</span>
                                </a>
                            </li>
                            @endcan
                            <li class="menu-item">
                                <a href="{{ route('set-shift') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">ตั้งเวลาการทำงาน</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('count-train') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">บันทึกการนับกะบะ</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>
                @endcan
                @can('view PRO')
                <li class="menu-item hs-accordion font-prompt">
                    <a href="javascript:void(0)"
                        class="hs-accordion-toggle group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5 hs-accordion-active:bg-default-100/5 hs-accordion-active:text-default-100">
                        <span class="text-2xl fa-solid fa-user-gear"></span>
                        <span class="menu-text"> ช่างเทคนิค </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div id="sidenavLevel"
                        class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300">
                        <ul class="mt-1 space-y-1">
                            @can('update PRO')
                            <li class="menu-item">
                                <a href="{{ route('machinery') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">รายการเครื่องจักร</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('list-spare-part') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">รายการ Spare Parts</span>
                                </a>
                            </li>
                            @endcan
                        </ul>
                    </div>
                </li>
                @endcan

                @can('create QAC')
                <li class="menu-item hs-accordion font-prompt">
                    <a href="javascript:void(0)"
                        class="hs-accordion-toggle group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5 hs-accordion-active:bg-default-100/5 hs-accordion-active:text-default-100">
                        <span class="text-2xl fa-solid fa-microscope"></span>
                        <span class="menu-text"> ฝ่ายควบคุมคุณภาพ </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div id="sidenavLevel"
                        class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300">
                        <ul class="mt-1 space-y-1">
                            <li class="menu-item">
                                <a href="{{ route('certificate') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">COA น้ำมันปาล์มดิบ</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('certificate.kn') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">COA เมล็ดในปาล์ม</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('ffb.calculator') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">คำนวณ FFA</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('oil.calculator') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">คำนวณ Moisture Oil</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endcan


                @can('create MAR')
                <li class="menu-item hs-accordion font-prompt">
                    <a href="javascript:void(0)"
                        class="hs-accordion-toggle group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5 hs-accordion-active:bg-default-100/5 hs-accordion-active:text-default-100">
                        <span class="text-2xl fa-solid fa-comments-dollar"></span>
                        <span class="menu-text"> ฝ่ายขายและการตลาด </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div id="sidenavLevel"
                        class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300">
                        <ul class="mt-1 space-y-1">
                            <li class="menu-item">
                                <a href="{{ route('sales-plan') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">แผนการโหลดสินค้า</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endcan

                @can('view ACC')
                <li class="menu-item hs-accordion font-prompt">
                    <a href="javascript:void(0)"
                        class="hs-accordion-toggle group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5 hs-accordion-active:bg-default-100/5 hs-accordion-active:text-default-100">
                        <span class="text-2xl fa-solid fa-money-bill-transfer"></span>
                        <span class="menu-text"> ฝ่ายบัญชีและการเงิน </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div id="sidenavLevel"
                        class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300">
                        <ul class="mt-1 space-y-1">
                            <li class="menu-item">
                                <a href="{{ route('purchase-price') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">บันทึกราคารับซื้อ</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="mt-1 space-y-1">
                            <li class="menu-item">
                                <a href="{{ route('receive-price') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">รายการเบิกเงินสด</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endcan

                @can('view HRE')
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
                            {{-- <li class="menu-item">
                                <a href="{{ route('id-card') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">ข้อมูลบัตร</span>
                                </a>
                            </li> --}}
                            <li class="menu-item">
                                <a href="{{ route('employee.dashboard') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">Dashboard</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('stock-card') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">รายการเบิกวัสดุอุปกรณ์</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('material') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">รายการวัสดุอุปกรณ์</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('stock-report') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">รายงานเบิก</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('leave.request') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">แบบฟอร์มขอลางาน</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('leave.requests') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">รายการคำขอลางาน</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('employee.leaveSum') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">ข้อมูลการลา</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('overtime.list') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">ข้อมูลการทำ OT</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('cardaid') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">บันทึกเอกสารรับเข้า</span>
                                </a>
                            </li>
                            {{-- <li class="menu-item">
                                <a href="{{ route('aid.detail') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">บันทึกเอกสารรับเข้า</span>
                                </a>
                            </li> --}}
                        </ul>
                    </div>
                </li>
                @endcan

                @can('view ALL')
                <li class="menu-item hs-accordion font-prompt">
                    <a href="javascript:void(0)"
                        class="hs-accordion-toggle group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5 hs-accordion-active:bg-default-100/5 hs-accordion-active:text-default-100">
                        <span class="text-2xl fa-solid fa-folder-tree"></span>
                        <span class="menu-text"> ฝ่ายแผนพัฒนาคุณภาพ </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div id="sidenavLevel"
                        class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300">
                        <ul class="mt-1 space-y-1">
                            <li class="menu-item">
                                <a href="{{ route('document-action') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">ขอดำเนินการเอกสาร</span>
                                </a>
                            </li>
                            @can('view QMR')
                            <li class="menu-item">
                                <a href="{{ route('master-list') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">รายงานใบขอดำเนินการเอกสาร</span>
                                </a>
                            </li>
                            @endcan
                        </ul>
                    </div>
                </li>
                @endcan

                @can('view IT')
                <li class="menu-item hs-accordion font-prompt">
                    <a href="javascript:void(0)"
                        class="hs-accordion-toggle group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5 hs-accordion-active:bg-default-100/5 hs-accordion-active:text-default-100">
                        <span class="text-2xl fa-solid fa-circle-info"></span>
                        <span class="menu-text"> ฝ่ายเทคโนโลยีสารสนเทศ </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div id="sidenavLevel"
                        class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300">
                        <ul class="mt-1 space-y-1">
                            @can('view IT')
                             <li class="menu-item">
                                <a href="{{ route('asset.information') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">ทรัพย์สินสารสนเทศ</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('computer') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">คอมพิวเตอร์</span>
                                </a>
                            </li>

                            <li class="menu-item">
                                <a href="{{ route('windows') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">license Windows</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('office') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">license Office</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('learning.form') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">แบบฟอร์มสื่อการเรียนรู้</span>
                                </a>
                            </li>
                            @endcan
                        </ul>
                    </div>
                </li>
                @endcan

                @can('view ALL')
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

                @can('view ALL')
                <li class="menu-item hs-accordion font-prompt">
                    <a href="javascript:void(0)"
                        class="hs-accordion-toggle group flex items-center gap-x-3.5 rounded-md px-3 py-2 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5 hs-accordion-active:bg-default-100/5 hs-accordion-active:text-default-100">
                        <span class="text-2xl fa-solid fa-screwdriver-wrench"></span>
                        <span class="menu-text"> ซ่อมบำรุง </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div id="sidenavLevel"
                        class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300">
                        <ul class="mt-1 space-y-1">
                            <li class="menu-item">
                                <a href="{{ route('work-order') }}"
                                    class="flex items-center gap-x-3.5 rounded-md px-3 py-1.5 text-sm font-medium text-default-100 transition-all hover:bg-default-100/5">
                                    <i class="menu-dot"></i>
                                    <span class="menu-text">แจ้งซ่อม</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endcan

                @can('view user')
                <li class="px-3 py-2 text-sm font-medium text-default-400">Permission</li>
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
