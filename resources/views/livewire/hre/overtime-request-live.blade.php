<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายทรัพยากรบุคคล', 'title' => 'ระบบบันทึกการทำงานล่วงเวลา (OT)'])



    <!-- Header Section -->
    <div class="p-4 mb-6 bg-white shadow-md rounded-xl">
        <p class="mb-4 ml-2 text-gray-600 font-anuphan">กรุณาเลือกพนักงานและระบุเวลาการทำงานล่วงเวลา</p>
        <!-- Main Split Layout -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Left Panel - Employee Selection -->
            <div class="overflow-hidden bg-white border border-gray-200 rounded-lg">
                <div class="p-4 text-white bg-blue-600">
                    <h3 class="flex items-center text-lg font-semibold font-anuphan">
                        <i class="mr-2 fas fa-users"></i> รายชื่อพนักงาน
                    </h3>
                </div>

                <livewire:hre.employee-selection-live />

            </div>

            <!-- Right Panel - Overtime Entry -->
            <div class="overflow-hidden bg-white border border-gray-200 rounded-lg">
                <div class="p-4 text-white bg-green-600">
                    <h3 class="flex items-center text-lg font-semibold font-anuphan">
                        <i class="mr-2 fas fa-clock"></i> รายการทำงานล่วงเวลา
                    </h3>
                </div>
                <livewire:hre.selected-employees />
            </div>
        </div>
    </div>
</div>
