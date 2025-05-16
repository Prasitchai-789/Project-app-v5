@extends('layouts.root')

@section('css')
<script src="https://unpkg.com/@pdf-lib/fontkit@0.0.4"></script>
<script src="https://unpkg.com/pdf-lib@1.4.0"></script>
<script src="https://unpkg.com/downloadjs@1.4.7"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/nprogress/nprogress.css" />

@endsection

@section('content')

<livewire:hre.leave-request-list/>
<livewire:global-loading>


@endsection


@section('script')

<script>
    window.addEventListener('modifyPdfLeave', function(event) {
        modifyPdf(event.detail.leaveData);
    });


    const { degrees, PDFDocument, rgb, StandardFonts } = PDFLib;

    async function modifyPdf(leaveData) {
        const loadingElement = document.getElementById("loading");
        loadingElement.style.display = "block"; // แสดง Loading

            function formatThaiDate(dateString) {
            const date = new Date(dateString);
            const thaiMonths = [
                "มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน", "พฤษภาคม", "มิถุนายน",
                "กรกฎาคม", "สิงหาคม", "กันยายน", "ตุลาคม", "พฤศจิกายน", "ธันวาคม"
            ];
            const day = date.getDate();
            const month = thaiMonths[date.getMonth()];
            const year = date.getFullYear() + 543; // แปลงเป็น พ.ศ.
            return `${day} ${month} ${year}`;
        }

    try {
        const pdfUrl = '/pdfs/FM-HRE-61-0068_Rev.02.pdf';
        const existingPdfBytes = await fetch(pdfUrl).then(res => res.arrayBuffer());

        const pdfDoc = await PDFDocument.load(existingPdfBytes);
        pdfDoc.registerFontkit(fontkit);

        const thaiFontBytes = await fetch('https://script-app.github.io/font/THSarabunNew.ttf').then(res => res.arrayBuffer());
        const thaiFont = await pdfDoc.embedFont(thaiFontBytes);

        const empName = leaveData.EmpName;
        const fileName = `ใบลา_${empName}.pdf`;

        const firstPage = pdfDoc.getPages()[0];
        const { width, height } = firstPage.getSize();

        function drawText(text, x, y, size = 14) {
            if (text) {
                firstPage.drawText(text, { x, y, size, font: thaiFont, color: rgb(0.1, 0.1, 0.95) });
            }
        }

       // 🔹 ใส่ข้อมูลในเอกสาร
        // drawText(leaveData.EmpID, width / 2 + 115, height / 2 + 302, 16);
        drawText(leaveData.EmpName, 150, 580);
        drawText(leaveData.Position, 302, 580);
        drawText(leaveData.DeptName, 435, 580);
        drawText(leaveData.TypeDayOffID, 95, 638);
        drawText(leaveData.mgr, 95, 620);
        drawText(leaveData.DocText, 170, 555);
        drawText(formatThaiDate(leaveData.DateStart), 105, 535);
        drawText(formatThaiDate(leaveData.DateEnd), 260, 535);

        drawText(leaveData.EmpName, 270, 405);

        const pdfBytes = await pdfDoc.save();
        download(pdfBytes, fileName, "application/pdf");

        console.log('PDF ได้ถูกสร้างและดาวน์โหลดเรียบร้อยแล้ว');
    } catch (error) {
        console.error("เกิดข้อผิดพลาด:", error);
        alert("เกิดข้อผิดพลาดในการสร้างไฟล์ PDF");
    }
    finally {
        loadingElement.style.display = "none"; // ซ่อน Loading
        }
}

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

