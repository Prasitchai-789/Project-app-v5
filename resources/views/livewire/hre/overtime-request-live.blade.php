<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายทรัพยากรบุคคล', 'title' => 'ระบบบันทึกการทำงานล่วงเวลา
    (OT)'])



    <!-- Header Section -->
    <div class="p-4 mb-6 bg-white shadow-md rounded-xl">
        <p class="mb-4 ml-2 text-gray-600 font-anuphan">กรุณาเลือกพนักงานและระบุเวลาการทำงานล่วงเวลา</p>
        <!-- Main Split Layout -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Left Panel - Employee Selection -->
            <div class="overflow-hidden bg-white border border-gray-200 rounded-lg">
                <div class="p-4 text-white bg-blue-600">
                    <h3 class="flex items-center text-lg font-semibold font-anuphan">
                        <i class="mr-2 fas fa-users"></i> รายชื่อพนักงาน
                    </h3>
                </div>

                <livewire:hre.employee-selection-live />

            </div>

            <!-- Right Panel - Overtime Entry -->
            <div class="overflow-hidden bg-white border border-gray-200 rounded-lg">
                <div class="p-4 text-white bg-green-600">
                    <h3 class="flex items-center text-lg font-semibold font-anuphan">
                        <i class="mr-2 fas fa-clock"></i> รายการทำงานล่วงเวลา
                    </h3>
                </div>
                <livewire:hre.selected-employees />
            </div>
        </div>
    </div>

    <div wire:target="confirmedGeneratePDF" wire:loading wire:loading.attr="disabled" wire:key="loading-indicator"
        class="font-prompt" style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
         background: rgba(0, 0, 0, 0.7); color: white; padding: 15px 20px;
         border-radius: 15px; font-size: 16px; font-weight: bold; z-index: 9999;">
        กำลังสร้างเอกสาร
        <button type="button"
            class="inline-flex items-center justify-center gap-3 px-5 py-2 text-base font-semibold tracking-wide text-center align-middle duration-500 rounded-full cursor-default border-primary/10 text-primary hover:text-white">
            <div class="animate-spin w-5 h-5 border-[3px] border-current border-t-transparent rounded-full"
                role="status" aria-label="loading">
                <span class="sr-only">Loading...</span>
            </div>
            Loading...
        </button>
    </div>

</div>



<script>
    window.addEventListener('modifyPdfOT', function(event) {
        console.log("ข้อมูล:", event.detail.overtimeData); // ✅ ตรวจดูตรงนี้
        modifyPdf(event.detail.overtimeData);
    });


    const { degrees, PDFDocument, rgb, StandardFonts } = PDFLib;

    async function modifyPdf(overtimeData) {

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
        const pdfUrl = '/pdfs/FM-HRE-59-0020_Rev.02.pdf';
        const existingPdfBytes = await fetch(pdfUrl).then(res => res.arrayBuffer());

        const pdfDoc = await PDFDocument.load(existingPdfBytes);
        pdfDoc.registerFontkit(fontkit);

        const thaiFontBytes = await fetch('https://script-app.github.io/font/THSarabunNew.ttf').then(res => res.arrayBuffer());
        const thaiFont = await pdfDoc.embedFont(thaiFontBytes);

        const firstPage = pdfDoc.getPages()[0];
        const { width, height } = firstPage.getSize();

        function drawText(text, x, y, size = 14) {
            if (text) {
                firstPage.drawText(text, { x, y, size, font: thaiFont, color: rgb(0.1, 0.1, 0.95) });
            }
        }

        // ✅ แสดง "วันที่" และ "ฝ่าย" ที่มุมบน
        if (overtimeData?.length > 0) {
            drawText( formatThaiDate(overtimeData[0].OTDate || ''), 450, 673, 16);
            drawText( (overtimeData[0].EmpDept || ''), 65, 673, 16);
        }


        let startY = 605;
        const rowHeight = 21;


        drawText('', 50, startY, 14);
        drawText('', 130, startY, 14);
        drawText('', 230, startY, 14);
        drawText('', 310, startY, 14);
        drawText('', 400, startY, 14);

        startY -= rowHeight;

        overtimeData.forEach((ot, index) => {
            drawText((index + 1).toString(), 50, startY);

            drawText(ot.EmpName, 100, startY);
            drawText(ot.TimeStart, 340, startY);
            drawText(ot.TimeEnd, 390, startY);
            drawText(ot.TotalOT, 455, startY);
            startY -= rowHeight;
        });

        const pdfBytes = await pdfDoc.save();
        download(pdfBytes, "ใบขอทำงานล่วงเวลา.pdf", "application/pdf");

        console.log('PDF ได้ถูกสร้างและดาวน์โหลดเรียบร้อยแล้ว');
    } catch (error) {
        console.error("เกิดข้อผิดพลาด:", error);
        alert("เกิดข้อผิดพลาดในการสร้างไฟล์ PDF");
    }
    finally {
            location.reload();
        }
}

window.addEventListener("alertLoadPDF", (event) => {
    let data = event.detail;
    const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            cancelButton: "bg-danger me-2 p-3 rounded text-white font-anuphan",
            confirmButton: "bg-green-600 me-2 p-3 rounded text-white font-anuphan",
            title: "font-prompt text-2xl",
            htmlContainer: "font-prompt text-lg",
        },
        buttonsStyling: false
    });

    swalWithBootstrapButtons.fire({
        title: "บันทึกข้อมูลสำเร็จ",
        text: "คุณต้องการโหลด PDF หรือไม่?",
        icon: "success",
        showCancelButton: true,
        confirmButtonText: "Yes, load PDF!",
        cancelButtonText: "No, cancel!",
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            swalWithBootstrapButtons.fire({
                title: "กำลังโหลด PDF...",
                text: "กรุณารอสักครู่",
                icon: "info",
                showConfirmButton: false,
                timer: 1500
            });

            Livewire.dispatch("generatePDF");
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            swalWithBootstrapButtons.fire({
                title: "ยกเลิกแล้ว",
                text: "ระบบจะไม่โหลด PDF",
                icon: "error"
            });
            setTimeout(() => {
            location.reload();
            }, 1500);
        }
    });
});


window.addEventListener("pdfGenerated", () => {
    // โหลดเสร็จแล้ว ค่อยรีโหลด
    location.reload(); // หรือ location.href = location.href;
});

</script>
