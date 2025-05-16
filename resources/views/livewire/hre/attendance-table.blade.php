<div>
     <button wire:click="fetchData" style="padding:10px 20px; font-size:16px;">
        ดึงข้อมูลจากเครื่องสแกน
    </button>
    <div wire:poll.10s="loadAttendances">

    <table border="1" cellpadding="6" cellspacing="0" style="width:100%; text-align:left;">
        <thead>
            <tr>
                <th>ชื่อพนักงาน</th>
                <th>เวลาสแกน</th>
                <th>ประเภทสแกน</th>
                <th>สถานะ</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($attendances as $att)
                <tr>
                    <td>{{ $att->user->name }}</td>
                    <td>{{ $att->scan_time }}</td>
                    <td>{{ ucfirst($att->scan_type) }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $att->status)) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

</div>
