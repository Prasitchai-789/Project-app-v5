<div id="global-loading"
    class="hidden font-prompt lg:block inset-99 z-[9999] flex items-center justify-center bg-black/50"
    style="display: none ; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(29, 29, 29, 0.7); color: white; padding: 15px 20px; border-radius: 15px; font-size: 16px; font-weight: bold;">
    <div class="relative flex flex-col items-center justify-center">
        <!-- Spinner ที่อยู่กลางจออย่างแท้จริง -->
        <div class="w-12 h-12 border-4 border-blue-500 rounded-full border-t-transparent animate-spin"></div>

        <!-- ข้อความที่อยู่ด้านล่าง spinner -->
        <div class="mt-4 text-center">
            <div class="text-lg font-semibold text-white font-prompt">กำลังประมวลผล...</div>
            <div class="mt-2 text-sm text-white/80 font-anuphan">โปรดรอสักครู่</div>
            <div class="mt-1 text-xs text-white/60 font-anuphan">ระบบกำลังทำงาน กรุณาอย่าปิดหน้าต่างนี้</div>
        </div>
    </div>
</div>

<script>
    const loadingElement = document.getElementById("global-loading");

    // // แสดง loading ตอน DOM โหลด
    window.addEventListener("DOMContentLoaded", () => {
        if (loadingElement) {
            loadingElement.style.display = "block";
        }
    });

    // ซ่อน loading เมื่อโหลดทุกอย่างเสร็จ
    window.addEventListener("load", () => {
        if (loadingElement) {
            setTimeout(() => {
                loadingElement.style.display = "none";
            }, 200); // ปรับดีเลย์ตามต้องการ
        }
    });

    // แสดง loading เมื่อคลิกลิงก์ที่เปลี่ยนหน้าเท่านั้น
    // document.addEventListener("click", function (e) {
    //     const target = e.target.closest("a");
    //     if (target) {
    //         const href = target.getAttribute("href");

    //         // ถ้า href ไม่มีค่าหรือเป็น void/anchor ไม่ต้องแสดง loading
    //         if (
    //             !href ||
    //             href === "#" ||
    //             href.startsWith("javascript:") ||
    //             target.getAttribute("target") === "_blank"
    //         ) {
    //             return;
    //         }

    //         // แสดง loading ถ้าเป็นลิงก์เปลี่ยนหน้า
    //         if (loadingElement) {
    //             loadingElement.style.display = "block";
    //         }
    //     }
    // });
</script>

