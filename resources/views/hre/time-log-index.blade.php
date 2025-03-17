@extends('layouts.root')

@section('css')
{{-- @vite(['node_modules/jsvectormap/dist/css/jsvectormap.min.css']) --}}
@endsection

@section('content')

<livewire:hre.time-log-live/>

@endsection


@section('script')
<script>
window.addEventListener('livewire:load', function () {
    console.log("Livewire loaded");
    if (error.code === error.PERMISSION_DENIED) {
    alert('Permission to access location was denied.');
} else {
    alert('An error occurred while retrieving your location.');
}
    // ตรวจสอบว่า Geolocation ใช้งานได้
    if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function (position) {
        let latitude = position.coords.latitude;
        let longitude = position.coords.longitude;
        console.log('Latitude:', latitude);
        console.log('Longitude:', longitude);
    }, function (error) {
        console.error('Error:', error);
        alert('Error retrieving location');
    });
} else {
    alert('Geolocation is not supported by this browser.');
}

});
</script>
{{-- @vite(['resources/js/pages/dashboard.js']) --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endsection

