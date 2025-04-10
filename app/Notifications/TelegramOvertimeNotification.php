<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TelegramOvertimeNotification extends Notification
{
    use Queueable;

    protected $overtime;

    public function __construct($overtime)
    {
        $this->overtime = $overtime;
    }

    public function via($notifiable)
    {
        return [TelegramChannel::class];
    }

    public function toTelegram($notifiable)
    {
        $message = "📢 *แจ้งการทำงานล่วงเวลา*\n\n";
        $message .= "📅 วันที่: {$this->overtime->OTDate}\n";
        $message .= "⏰ เวลา: {$this->overtime->TimeStart} - {$this->overtime->TimeEnd}\n";
        $message .= "🕒 รวมชั่วโมง: {$this->overtime->TotalOT} ชั่วโมง\n";
        $message .= "📝 หมายเหตุ: {$this->overtime->Remarks}\n\n";
        $message .= "ขอบคุณสำหรับการทำงานหนักของคุณ!";

        return TelegramMessage::create()
            ->to($notifiable->TelegramID)
            ->content($message)
            ->button('ดูรายละเอียด', url('/overtime/' . $this->overtime->OTID));
    }

}
