@extends('layouts.root')

@section('css')
<script src="https://unpkg.com/@pdf-lib/fontkit@0.0.4"></script>
<script src="https://unpkg.com/pdf-lib@1.4.0"></script>
<script src="https://unpkg.com/downloadjs@1.4.7"></script>
@endsection

@section('content')

<livewire:qac.certificate-kn-live />
{{-- <livewire:global-loading> --}}

@endsection


@section('script')

<script>
    window.addEventListener('modifyPdfCOA', function(event) {
        modifyPdf(event.detail.COAData);
    });


    const { degrees, PDFDocument, rgb, StandardFonts } = PDFLib;

    async function modifyPdf(COAData) {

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
        const pdfUrl = '/pdfs/isp_coa_kn.pdf';
        const existingPdfBytes = await fetch(pdfUrl).then(res => res.arrayBuffer());

        const pdfDoc = await PDFDocument.load(existingPdfBytes);
        pdfDoc.registerFontkit(fontkit);

        // 🔹 โหลดภาพลายเซ็น
        const signatureBytes = await fetch('/images/signature/prapaporn.png').then(res => res.arrayBuffer());
        const signatureImage = await pdfDoc.embedPng(signatureBytes);
        // 🔹 กำหนดขนาดภาพและวาดลงในหน้า PDF
        const sigDims = signatureImage.scale(0.25);

         // 🔹 โหลดภาพลายเซ็น
         const signatureUser = await fetch(COAData.coa_user).then(res => res.arrayBuffer());
        const signatureImageUser = await pdfDoc.embedPng(signatureUser);
        // 🔹 กำหนดขนาดภาพและวาดลงในหน้า PDF
        const sigDimsUser = signatureImageUser.scale(0.10);

        const coaNumber = COAData.car_number;
        const fileName = `COA_${coaNumber}.pdf`;

        const thaiFontBytes = await fetch('https://script-app.github.io/font/THSarabunNew.ttf').then(res => res.arrayBuffer());
        const thaiFont = await pdfDoc.embedFont(thaiFontBytes);

        const firstPage = pdfDoc.getPages()[0];
        const { width, height } = firstPage.getSize();

        function drawText(text, x, y, size = 14) {
            if (text) {
                firstPage.drawText(text, { x, y, size, font: thaiFont, color: rgb(0.1, 0.1, 0.95) });
            }
        }

       // 🔹 ใส่ข้อมูลในเอกสาร
        drawText(COAData.Date, 153, 620);
        drawText(COAData.customer, 150, 600);
        drawText(COAData.product, 410, 600);
        drawText(COAData.car_number, 410, 584);
        drawText(COAData.coa_number, 410, 640);
        drawText(COAData.coa_lot, 410, 620);
        drawText(COAData.coa_tank, 153, 585);
        drawText(COAData.result_shell, 425, 530);
        drawText(COAData.result_kn_moisture, 425, 512);
        firstPage.drawImage(signatureImageUser, {
            x: 175, // พิกัด x
            y: 262, // พิกัด y
            width: sigDimsUser.width,
            height: sigDimsUser.height,
        });
        firstPage.drawImage(signatureImage, {
            x: 425, // พิกัด x
            y: 262, // พิกัด y
            width: sigDims.width,
            height: sigDims.height,
        });
        drawText(COAData.Date, 175, 209);
        drawText(COAData.Date, 425, 209);

        const pdfBytes = await pdfDoc.save();
        download(pdfBytes, fileName, "application/pdf");

        console.log('PDF ได้ถูกสร้างและดาวน์โหลดเรียบร้อยแล้ว');
    } catch (error) {
        console.error("เกิดข้อผิดพลาด:", error);
        alert("เกิดข้อผิดพลาดในการสร้างไฟล์ PDF");
    }
    finally {
        }
}
</script>

<script>
    window.addEventListener('modifyPdfCar', function(event) {
        modifyPdfCar(event.detail.COAData);
    });

    async function modifyPdfCar(COAData) {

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
        const pdfUrl = '/pdfs/FormCheck.pdf';
        const existingPdfBytes = await fetch(pdfUrl).then(res => res.arrayBuffer());

        const pdfDoc = await PDFDocument.load(existingPdfBytes);
        pdfDoc.registerFontkit(fontkit);

        // 🔹 โหลดภาพลายเซ็น
        const signatureBytes = await fetch('/images/signature/prapaporn.png').then(res => res.arrayBuffer());
        const signatureImage = await pdfDoc.embedPng(signatureBytes);
        // 🔹 กำหนดขนาดภาพและวาดลงในหน้า PDF
        const sigDims = signatureImage.scale(0.25);

         // 🔹 โหลดภาพลายเซ็น
         const signatureUser = await fetch(COAData.coa_user).then(res => res.arrayBuffer());
        const signatureImageUser = await pdfDoc.embedPng(signatureUser);
        // 🔹 กำหนดขนาดภาพและวาดลงในหน้า PDF
        const sigDimsUser = signatureImageUser.scale(0.10);

        const coaNumber = COAData.car_number;
        const fileName = `COA_${coaNumber}.pdf`;

        const thaiFontBytes = await fetch('https://script-app.github.io/font/THSarabunNew.ttf').then(res => res.arrayBuffer());
        const thaiFont = await pdfDoc.embedFont(thaiFontBytes);

        const firstPage = pdfDoc.getPages()[0];
        const { width, height } = firstPage.getSize();

        function drawText(text, x, y, size = 14) {
            if (text) {
                firstPage.drawText(text, { x, y, size, font: thaiFont, color: rgb(0.1, 0.1, 0.95) });
            }
        }

       // 🔹 ใส่ข้อมูลในเอกสาร
        drawText(COAData.Date, 120, 647);
        drawText(COAData.customer, 120, 627);
        drawText(COAData.coa_tank, 120, 607);
        drawText(COAData.coa_number, 455, 700);
        drawText(COAData.product, 455, 648);
        drawText(COAData.car_number, 455, 629);
        drawText(COAData.result_shell, 377, 465,32);
        drawText(COAData.result_kn_moisture, 377, 445,32);
        drawText(COAData.result_kn_moisture, 377, 423,32);
        drawText(COAData.result_kn_moisture, 377, 403,32);
        drawText(COAData.result_kn_moisture, 120, 343,32);
        drawText(COAData.result_kn_moisture, 120, 245,32);
        firstPage.drawImage(signatureImageUser, {
            x: 415, // พิกัด x
            y: 290, // พิกัด y
            width: sigDimsUser.width,
            height: sigDimsUser.height,
        });
        firstPage.drawImage(signatureImage, {
            x: 425, // พิกัด x
            y: 165, // พิกัด y
            width: sigDims.width,
            height: sigDims.height,
        });

        const pdfBytes = await pdfDoc.save();
        download(pdfBytes, fileName, "application/pdf");

        console.log('PDF ได้ถูกสร้างและดาวน์โหลดเรียบร้อยแล้ว');
    } catch (error) {
        console.error("เกิดข้อผิดพลาด:", error);
        alert("เกิดข้อผิดพลาดในการสร้างไฟล์ PDF");
    }
    finally {
        }
}
</script>
@endsection
