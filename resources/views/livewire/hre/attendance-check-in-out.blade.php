<div>
    <button wire:click="getLocation">ตรวจสอบตำแหน่งปัจจุบัน</button>

    @if($latitude && $longitude)
        <p>ตำแหน่งปัจจุบัน: {{ $latitude }}, {{ $longitude }}</p>
        @if($address)
            <p>ที่อยู่: {{ $address }}</p>
        @endif
        <p>สถานะ: {{ $status }}</p>

        <button wire:click="checkIn" {{ !$isInAllowedArea ? 'disabled' : '' }}>
            ลงเวลาเข้า
        </button>
        <button wire:click="checkOut" {{ !$isInAllowedArea ? 'disabled' : '' }}>
            ลงเวลาออก
        </button>

        @if(!$isInAllowedArea)
            <p class="text-red-500">คุณไม่อยู่ในพื้นที่ที่อนุญาตให้ลงเวลาได้</p>
        @endif
    @endif

    <h1>{{$show}}</h1>
    <script>
        window.addEventListener('get-location', () => {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        @this.set('latitude', position.coords.latitude);
                        @this.set('longitude', position.coords.longitude);
                    },
                    (error) => {
                        console.error("Error getting location: ", error);
                        alert('ไม่สามารถระบุตำแหน่งได้');
                    }
                );
            } else {
                alert('เบราว์เซอร์ของคุณไม่รองรับการระบุตำแหน่ง');
            }
        });
    </script>

<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" async defer></script>
</div>
