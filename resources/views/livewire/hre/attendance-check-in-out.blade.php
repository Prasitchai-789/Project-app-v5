<div>
    <div id="scanner-container">
        <h1>Barcode Scanner</h1>
        <button id="startButton" onclick="initBarcodeScanner()">Start Scanner</button>
        <button id="stopButton" onclick="stopScanner()" disabled>Stop Scanner</button>
        <div id="loading">Loading video stream...</div>
        <video id="video" playsinline></video>
        <div id="result">Scan result will appear here</div>
    </div>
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

    <h1>{{$barcode}}</h1>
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

<script src="https://unpkg.com/@zxing/library@0.19.1"></script>
    <script>
        let codeReader;
        let isScanning = false;

        async function initBarcodeScanner() {
    if (isScanning) return;

    document.getElementById('loading').style.display = 'block';
    document.getElementById('startButton').disabled = true;
    document.getElementById('stopButton').disabled = false;

    try {
        codeReader = new ZXing.BrowserQRCodeReader();

        // ตั้งค่าประเภทบาร์โค้ดที่ต้องการอ่าน
        codeReader.hints = {
            formats: ['EAN_13', 'CODE_128', 'QR_CODE'], // ระบุเฉพาะรูปแบบที่ต้องการ
            tryHarder: true,
            possibleFormats: ['EAN_13', 'CODE_128', 'QR_CODE']
        };

        const videoInputDevices = await codeReader.getVideoInputDevices();

        if (videoInputDevices.length === 0) {
            throw new Error('ไม่พบอุปกรณ์กล้อง');
        }

        const selectedDeviceId = videoInputDevices[0].deviceId;

        console.log('กำลังเริ่มสแกนเนอร์...');

        await codeReader.decodeFromVideoDevice(
            selectedDeviceId,
            'video',
            (result, error) => {
                if (result) {
                    console.log('สแกนได้ผลลัพธ์:', result);
                    document.getElementById('result').innerHTML = `
                        <strong>พบบาร์โค้ด:</strong> ${result.text}<br>
                        <strong>รูปแบบ:</strong> ${result.format}<br>
                        <strong>เวลา:</strong> ${new Date().toLocaleTimeString()}
                    `;

                    // ส่งไปยัง Livewire
                    if (typeof Livewire !== 'undefined') {
                        console.log('กำลังส่งข้อมูลไปยัง Livewire:', result.text);
                        Livewire.dispatch('barcodeScanned', { barcode: result.text });
                    }

                    // หยุดสแกนชั่วคราวเพื่อป้องกันการอ่านซ้ำ
                    setTimeout(() => {
                        if (isScanning) {
                            codeReader.reset();
                            isScanning = false;
                            initBarcodeScanner(); // เริ่มสแกนใหม่
                        }
                    }, 1000);
                }

                if (error) {
                    if (!(error instanceof ZXing.NotFoundException)) {
                        console.error('เกิดข้อผิดพลาด:', error);
                    }
                }
            }
        );

        isScanning = true;
        document.getElementById('loading').style.display = 'none';

    } catch (error) {
        console.error('ข้อผิดพลาดในการเริ่มสแกนเนอร์:', error);
        document.getElementById('result').textContent = 'ข้อผิดพลาด: ' + error.message;
        document.getElementById('loading').style.display = 'none';
        document.getElementById('startButton').disabled = false;
    }
}
        function stopScanner() {
            if (codeReader && isScanning) {
                codeReader.reset();
                isScanning = false;
                document.getElementById('startButton').disabled = false;
                document.getElementById('stopButton').disabled = true;
                document.getElementById('result').textContent = 'Scanner stopped';
            }
        }
    </script>


</div>
