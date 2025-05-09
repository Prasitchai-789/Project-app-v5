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
            if (!navigator.geolocation) {
                alert('เบราว์เซอร์ไม่รองรับการระบุตำแหน่ง');
                return;
            }

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    @this.set('latitude', position.coords.latitude);
                    @this.set('longitude', position.coords.longitude);
                },
                (error) => {
                    let errorMessage = '';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMessage = 'คุณปิดการเข้าถึงตำแหน่ง กรุณาอนุญาตใน Settings';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage = 'ข้อมูลตำแหน่งไม่พร้อมใช้งาน';
                            break;
                        case error.TIMEOUT:
                            errorMessage = 'การขอตำแหน่งใช้เวลานานเกินไป';
                            break;
                        default:
                            errorMessage = 'เกิดข้อผิดพลาดไม่ทราบสาเหตุ';
                    }
                    alert(errorMessage);
                },
                {
                    enableHighAccuracy: true,  // ใช้ GPS แม่นยำสูง
                    timeout: 10000,          // หมดเวลาใน 10 วินาที
                    maximumAge: 0            // ไม่ใช้ค่าแคช
                }
            );
        });
    </script>

</div>
