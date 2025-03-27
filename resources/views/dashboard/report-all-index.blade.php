@extends('layouts.root')

@section('css')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
@endsection

@section('content')

<livewire:dashboard.report-all-live/>

@endsection


@section('script')
<script>
    // Enable pusher logging - don't include this in production
    Pusher.logToConsole = true;

    var pusher = new Pusher('5e2e0382066d67e433a6', {
      cluster: 'ap1'
      
    });

    var channel = pusher.subscribe('notificationPickup');
channel.bind('form-submit', function(data) {  
    console.log('data', data);
    
    Swal.fire({
        position: 'center',
        icon: 'success',
        title: data.title,
        text: data.text,
        showConfirmButton: false,
        timer: 1500,
        customClass: {
            title: "font-anuphan", // เพิ่มคลาสสำหรับ title
            htmlContainer: "font-anuphan text-md",
        },
    });

    // รอให้ Swal แสดงผลก่อนรีโหลดหน้า
    setTimeout(() => {
        location.reload();
    }, 1000);
});
</script>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

{{-- @vite(['resources/js/pages/graph-palm.js']) --}}


@endsection
