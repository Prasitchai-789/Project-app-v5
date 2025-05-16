@extends('layouts.root')

@section('css')
<script src="https://unpkg.com/@pdf-lib/fontkit@0.0.4"></script>
<script src="https://unpkg.com/pdf-lib@1.4.0"></script>
<script src="https://unpkg.com/downloadjs@1.4.7"></script>
{{-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script> --}}

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/nprogress/nprogress.css" />
@endsection

@section('content')

<livewire:technician.work-order-live />
{{-- <livewire:global-loading> --}}


@endsection


@section('script')


<script>
    window.addEventListener('modifyPdf', function(event) {
        modifyPdf(event);
    });

    const { degrees, PDFDocument, rgb, StandardFonts } = PDFLib;

    async function modifyPdf(event) {

        try {
            // ดึง PDF ต้นฉบับ
            const pdfUrl = '/pdfs/FM-ITE-68-0004_Network.pdf';
            const existingPdfBytes = await fetch(pdfUrl).then(res => res.arrayBuffer());

            // โหลด PDF
            const pdfDoc = await PDFDocument.load(existingPdfBytes);
            pdfDoc.registerFontkit(fontkit);

            // โหลดฟอนต์ภาษาไทย
            const thaiFontBytes = await fetch('https://script-app.github.io/font/THSarabunNew.ttf').then(res => res.arrayBuffer());
            const thaiFont = await pdfDoc.embedFont(thaiFontBytes);

            // ดึงหน้าแรก
            const firstPage = pdfDoc.getPages()[0];
            const { width, height } = firstPage.getSize();

            // 🔹 ฟังก์ชันช่วยใส่ข้อความลง PDF
            function drawText(text, x, y, size = 14) {
                if (text) {
                    firstPage.drawText(text, { x, y, size, font: thaiFont, color: rgb(0.1, 0.1, 0.95) });
                }
            }

            // 🔹 ใส่ข้อมูลในเอกสาร
            drawText(event.detail.Number, width / 2 + 115, height / 2 + 302, 16);
            drawText(event.detail.NameOfInformant, 77, 700);
            drawText(event.detail.NameOfInformant, 340, 560);
            drawText(event.detail.Date, 370, 540);
            drawText('', 258, 700); // แผนก
            drawText('', 358, 700); // ฝ่าย
            drawText(event.detail.Location, 155, 681);
            drawText(event.detail.MachineName, 394, 681);
            drawText(event.detail.Detail, 145, 644);
            drawText(event.detail.RepairDate, 115, 479);
            drawText(event.detail.finishDate, 285, 479);
            drawText(event.detail.RepairReport, 125, 423);
            drawText(event.detail.Technician, 305, 132);
            drawText(event.detail.finishDate, 310, 112);

            // 🔹 สร้างไฟล์ PDF ใหม่
            const pdfBytes = await pdfDoc.save();

            // 🔹 ดาวน์โหลด PDF
            download(pdfBytes, "ใบแจ้งซ่อม FM-ITE-68-0004.pdf", "application/pdf");

        } catch (error) {
            console.error("เกิดข้อผิดพลาด:", error);
            alert("เกิดข้อผิดพลาดในการสร้างไฟล์ PDF");
        } finally {
        }
    }
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Pusher.logToConsole = true;

        var pusher = new Pusher('5e2e0382066d67e433a6', {
            cluster: 'ap1',
            encrypted: true
        });

        var channel = pusher.subscribe('notification');
        channel.bind('test.notification', function (data) {
            Swal.fire({
                title: '📢 แจ้งเตือนใหม่!',
                // text: data.message,
                icon: 'info',
                confirmButtonText: 'ตกลง',
                customClass: {
                     title: "font-anuphan",
                },
            }).then((result) => {
                 if (result.isConfirmed) {
                    location.reload(); // รีโหลดหน้าเมื่อกด "ตกลง"
                }
            });
        });
    });
</script>


<script src="https://cdn.jsdelivr.net/npm/nprogress/nprogress.js"></script>
<script>
  // เริ่มแสดงแถบโหลด
  NProgress.start();

  // สมมติโหลดเสร็จเรียก NProgress.done()
  window.onload = () => {
    NProgress.done();
  }
</script>

@endsection
