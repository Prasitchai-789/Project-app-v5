@extends('layouts.root')

@section('css')
<script src="https://unpkg.com/@pdf-lib/fontkit@0.0.4"></script>
<script src="https://unpkg.com/pdf-lib@1.4.0"></script>
<script src="https://unpkg.com/downloadjs@1.4.7"></script>

@endsection

@section('content')

<livewire:hre.overtime-request-live />

@endsection


@section('script')

<script>
    window.addEventListener('modifyPdfOT', function(event) {
        modifyPdf(event);

    });

    const { degrees, PDFDocument, rgb, StandardFonts } = PDFLib;

    async function modifyPdf(event) {
        // const loadingElement = document.getElementById("loading");
        // loadingElement.style.display = "block"; // แสดง Loading

        try {
            // ดึง PDF ต้นฉบับ
            const pdfUrl = '/pdfs/FM-HRE-59-0020_Rev.02.pdf';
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

            // 🔹 ลูปข้อมูลพนักงานและแสดงใน PDF
    let yPosition = 650; // จุดเริ่มต้น Y ของข้อความ
    overtimeData.forEach((data, index) => {
        drawText(data.OTDate, 440, yPosition);  // ใส่วันที่ OT
        drawText(data.EmpID, 340, yPosition - 20);  // ใส่ EmpID
        drawText(data.TimeStart, 440, yPosition - 40);  // ใส่เวลาเริ่ม OT
        drawText(data.TimeEnd, 440, yPosition - 60);  // ใส่เวลาสิ้นสุด OT
        drawText(data.TotalOT, 440, yPosition - 80);  // ใส่ชั่วโมง OT

        yPosition -= 100; // ปรับตำแหน่ง Y สำหรับแถวถัดไป
    });

            // 🔹 สร้างไฟล์ PDF ใหม่
            const pdfBytes = await pdfDoc.save();

            // 🔹 ดาวน์โหลด PDF
            download(pdfBytes, "ใบขอทำงานล่วงเวลา.pdf", "application/pdf");

        } catch (error) {
            console.error("เกิดข้อผิดพลาด:", error);
            alert("เกิดข้อผิดพลาดในการสร้างไฟล์ PDF");
        // } finally {
        //     loadingElement.style.display = "none"; // ซ่อน Loading
        }
    }
</script>

@endsection
