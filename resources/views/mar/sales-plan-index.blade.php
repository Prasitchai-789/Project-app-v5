@extends('layouts.root')

@section('css')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script src="https://unpkg.com/@pdf-lib/fontkit@0.0.4"></script>
<script src="https://unpkg.com/pdf-lib@1.4.0"></script>
<script src="https://unpkg.com/downloadjs@1.4.7"></script>
@endsection

@section('content')

<livewire:mar.sales-plan-live />

<div id="loading" class="font-prompt"
    style="display: none ; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(0, 0, 0, 0.7); color: white; padding: 15px 20px; border-radius: 15px; font-size: 16px; font-weight: bold;">
    กำลังสร้างเอกสาร
    <button type="button"
        class="inline-flex items-center justify-center gap-3 px-5 py-2 text-base font-semibold tracking-wide text-center align-middle duration-500 rounded-full cursor-default border-primary/10 text-primary hover:text-white">
        <div class="animate-spin w-5 h-5 border-[3px] border-current border-t-transparent rounded-full" role="status"
            aria-label="loading">
            <span class="sr-only">Loading...</span>
        </div>
        Loading...
    </button> <!-- button-end -->
</div>

@endsection


@section('script')
<script>
    // Enable pusher logging - don't include this in production
    Pusher.logToConsole = true;

    var pusher = new Pusher('5e2e0382066d67e433a6', {
      cluster: 'ap1'

    });

    var channel = pusher.subscribe('notificationCOA');
    channel.bind('form-submit', function(data) {
    console.log('data', data);

    Swal.fire({
        position: 'center',
        icon: 'success',
        title: data.title,
        text: data.text,
        showConfirmButton: false,
        timer: 2000,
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

<script>
    window.addEventListener('modifyPdfCOA_ISP', function(event) {
        modifyPdfCOA_ISP(event.detail.COAData);
    });


    const { degrees, PDFDocument, rgb, StandardFonts } = PDFLib;

    async function modifyPdfCOA_ISP(COAData) {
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
        const pdfUrl = '/pdfs/HFM-QAC-59-0004_Rev.03.pdf';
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
        drawText(COAData.car_number, 410, 585);
        drawText(COAData.coa_number, 410, 640);
        drawText(COAData.coa_lot, 410, 620);
        drawText(COAData.coa_tank, 153, 585);
        drawText(COAData.result_FFA, 425, 530);
        drawText(COAData.result_moisture, 425, 510);
        drawText(COAData.result_IV, 425, 495);
        drawText(COAData.result_dobi, 425, 478);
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
        loadingElement.style.display = "none"; // ซ่อน Loading
        }
}
</script>

<script>
    window.addEventListener('modifyPdfCOA_MUN', function(event) {
        modifyPdfCOA_MUN(event.detail.COAData);
    });


    async function modifyPdfCOA_MUN(COAData) {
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
        const pdfUrl = '/pdfs/mun_coa.pdf';
        const existingPdfBytes = await fetch(pdfUrl).then(res => res.arrayBuffer());

        const pdfDoc = await PDFDocument.load(existingPdfBytes);
        pdfDoc.registerFontkit(fontkit);

        // 🔹 โหลดภาพลายเซ็น
        const signatureBytes = await fetch('/images/signature/peach.png').then(res => res.arrayBuffer());
        const signatureImage = await pdfDoc.embedPng(signatureBytes);
        // 🔹 กำหนดขนาดภาพและวาดลงในหน้า PDF
        const sigDims = signatureImage.scale(0.15);

         // 🔹 โหลดภาพลายเซ็น
         const signatureUser = await fetch('/images/signature/fan.png').then(res => res.arrayBuffer());
        const signatureImageUser = await pdfDoc.embedPng(signatureUser);
        // 🔹 กำหนดขนาดภาพและวาดลงในหน้า PDF
        const sigDimsUser = signatureImageUser.scale(0.25);

        const coaNumber = COAData.car_number;
        const fileName = `COA_MUN_${coaNumber}.pdf`;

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
        drawText(COAData.car_number, 410, 585);
        drawText(COAData.coa_number, 410, 640);
        drawText(COAData.coa_lot, 410, 620);
        drawText(COAData.coa_tank, 153, 585);
        drawText(COAData.result_FFA, 425, 530);
        drawText(COAData.result_moisture, 425, 510);
        drawText(COAData.result_IV, 425, 495);
        drawText(COAData.result_dobi, 425, 478);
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
        loadingElement.style.display = "none"; // ซ่อน Loading
        }
}
</script>

<script>
    window.addEventListener('modifyPdfCOA_ISPkn', function(event) {
        modifyPdfCOA_ISPkn(event.detail.COAData);
    });

    async function modifyPdfCOA_ISPkn(COAData) {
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
        loadingElement.style.display = "none"; // ซ่อน Loading
        }
}
</script>

<script>
    window.addEventListener('modifyPdfCOA_MUNkn', function(event) {
        modifyPdfCOA_MUNkn(event.detail.COAData);
    });

    async function modifyPdfCOA_MUNkn(COAData) {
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
        const pdfUrl = '/pdfs/mun_coa_kn.pdf';
        const existingPdfBytes = await fetch(pdfUrl).then(res => res.arrayBuffer());

        const pdfDoc = await PDFDocument.load(existingPdfBytes);
        pdfDoc.registerFontkit(fontkit);

        // 🔹 โหลดภาพลายเซ็น
        const signatureBytes = await fetch('/images/signature/peach.png').then(res => res.arrayBuffer());
        const signatureImage = await pdfDoc.embedPng(signatureBytes);
        // 🔹 กำหนดขนาดภาพและวาดลงในหน้า PDF
        const sigDims = signatureImage.scale(0.15);

         // 🔹 โหลดภาพลายเซ็น
         const signatureUser = await fetch('/images/signature/fan.png').then(res => res.arrayBuffer());
        const signatureImageUser = await pdfDoc.embedPng(signatureUser);
        // 🔹 กำหนดขนาดภาพและวาดลงในหน้า PDF
        const sigDimsUser = signatureImageUser.scale(0.25);

        const coaNumber = COAData.car_number;
        const fileName = `COA_MUN_${coaNumber}.pdf`;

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
        drawText(COAData.car_number, 410, 581);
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
        loadingElement.style.display = "none"; // ซ่อน Loading
        }
}
</script>


<script>
    window.addEventListener('modifyPdfCar_kn', function(event) {
        modifyPdfCar_kn(event.detail.COAData);
    });

    async function modifyPdfCar_kn(COAData) {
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
        loadingElement.style.display = "none"; // ซ่อน Loading
        }
}
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@endsection
