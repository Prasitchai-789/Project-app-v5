@extends('layouts.root')

@section('css')

@endsection

@section('content')

<livewire:acc.receive-price-live/>
<livewire:global-loading>

@endsection


@section('script')
<script>
     document.addEventListener("DOMContentLoaded", function () {
        const PreviousBalanceInput = document.getElementById("previous_balance");
        const ReceiveAmountInput = document.getElementById("receive_amount");
        const CurrentBalanceInput = document.getElementById("current_balance");

        function formatNumberWithCommas(value) {
            return value.toLocaleString("en-US"); // แสดงคอมม่า
        }

        function parseNumber(value) {
            return parseFloat(value.replace(/,/g, "")) || 0; // ลบคอมม่าออกก่อนแปลงเป็นตัวเลข
        }

        function calculateCurrentBalance() {
            let PreviousBalance = parseFloat(PreviousBalanceInput.value.replace(/,/g, "")) || 0; // ลบคอมม่าและแปลงเป็นตัวเลข
            let ReceiveAmount = parseFloat(ReceiveAmountInput.value.replace(/,/g, "")) || 0; // ลบคอมม่าและแปลงเป็นตัวเลข

            let CurrentBalance = PreviousBalance + ReceiveAmount;

            // แสดงผลลัพธ์เป็นตัวเลขที่มีคอมม่า
            CurrentBalanceInput.value = CurrentBalance.toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
        }

        function handleInput(event) {
            let value = event.target.value.replace(/,/g, ""); // ลบคอมม่าออก
            if (!isNaN(value) && value !== "") {
                event.target.value = formatNumberWithCommas(Number(value)); // แสดงคอมม่า
            } else {
                event.target.value = ""; // ล้างค่าออกหากไม่ใช่ตัวเลข
            }
            calculateGoodNet(); // อัปเดตคำนวณ GoodNet ทุกครั้งที่เปลี่ยนค่า
        }

        // เมื่อมีการกรอกข้อมูลใน GoodNet หรือ Price2 จะคำนวณยอดเงินทันที
        ReceiveAmountInput.addEventListener("input", calculateCurrentBalance);
        PreviousBalanceInput.addEventListener("input", handleInput);
        ReceiveAmountInput.addEventListener("input", handleInput);
    });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endsection

