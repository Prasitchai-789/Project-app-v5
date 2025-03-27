<div>
    <div class="flex mb-4 space-x-2">
        <input type="text" wire:model.defer="searchInput" placeholder="ค้นหา..."
            class="w-full p-2 border rounded shadow">
        <button wire:click="search"
            class="px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-600">
            ค้นหา
        </button>
    </div>
     <!-- Table -->
     <div class="w-full overflow-x-auto font-anuphan">
        <table class="w-full bg-white border border-gray-200 divide-y divide-gray-200 table-auto min-w-max">
            <thead class="text-center bg-gray-200">
                <tr class="border">
                    <th class="p-3 border">ลำดับ</th>
                    <th class="p-3 border">วันที่</th>
                    <th class="p-3 border">รหัสบิล</th>
                    <th class="p-3 border">ประเภทรถ</th>
                    <th class="p-3 border">ทะเบียนรถ</th>
                    <th class="p-3 border">ชื่อลูกค้า</th>
                    <th class="p-3 border">เข้า</th>
                    <th class="p-3 border">ออก</th>
                    <th class="p-3 border">สุทธิ</th>
                    <th class="p-3 border">เกรด</th>
                    <th class="p-3 border">เจือบน</th>
                    <th class="p-3 text-center border">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($webappPOInvs as $webappPOInv)
                <tr class="text-gray-800 hover:bg-gray-100 hover:text-primary">
                    <td class="p-3 text-center border">
                        {{ ($webappPOInvs->firstItem() + $loop->index) }}
                    </td>
                    <td class="p-3 border">
                        {{ \Carbon\Carbon::parse($webappPOInv->DocuDate)->locale('th')->translatedFormat('d/m/Y') }}
                    </td>
                    <td class="p-3 border">{{$webappPOInv->BillID}}</td>
                    <td class="p-3 border">{{$webappPOInv->poInvDTCar->TypeCarName}}</td>
                    <td class="p-3 border">{{$webappPOInv->VendorCarID}}</td>
                    <td class="p-3 border">
                        {{ optional($webappPOInv->empVendor)->VendorTitle ?
                        optional($webappPOInv->empVendor)->VendorTitle .
                        optional($webappPOInv->empVendor)->VendorName :
                        optional($webappPOInv->empVendor)->VendorName }}
                    </td>
                    <td class="p-3 border text-end">
                        {{ number_format($webappPOInv->GoodIB, 0, '.', ',') }}
                    </td>
                    <td class="p-3 border text-end">
                        {{ number_format($webappPOInv->GoodOB, 0, '.', ',') }}
                    </td>
                    <td class="p-3 font-bold border text-end">
                        {{ number_format($webappPOInv->GoodNet, 0, '.', ',') }}
                    </td>
                    <td class="p-3 text-center border">{{$webappPOInv->Grade}}</td>
                    <td class="p-3 text-center border">{{$webappPOInv->Impurity}}</td>
                    <td class="p-2 text-center border min-w-[60px] relative">
                        <a href="#" wire:click='confirmEdit({{ $webappPOInv->POInvID  }})'>
                            <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                style="font-size: 16px; vertical-align: middle;"></i>
                        </a>
                        @can('delete user')
                        <a href="#" wire:click='confirmDelete({{ $webappPOInv->POInvID }})'>
                            <i class="fa-regular fa-trash-can text-danger hover:text-red-700 hover:scale-110"
                                style="font-size: 16px; vertical-align: middle;"></i>
                        </a>
                        @endcan
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="flex mt-4">
            {{ $webappPOInvs->links('vendor.livewire.custom-pagination') ?? '' }}
        </div>
    </div>
    
    <!-- End Table -->
</div>
