<?php

namespace App\Notifications;

use App\Export\ExportFromArrayExcel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Excel as BaseExcel;
use Maatwebsite\Excel\Facades\Excel;

class NotificationTemplate extends Notification  implements ShouldQueue
{
    use Queueable;

    public $data;
    public $delay;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(array $data, $delay = null)
    {
        $this->data = $data;
        $this->delay = $delay;
    }


    public function withDelay($notifiable)
    {
        return [
            'mail' => $this->delay ? now()->addSeconds($this->delay) : now(),
        ];
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $message = new MailMessage();
        $message->subject($this->data['subject'])
            ->greeting($this->data['greeting']);


        if (isset($this->data['cc']) && !empty($this->data['cc'])) {
            $message->cc(array_unique(array_column($this->data['cc'], 'email')));
        }

        if (isset($this->data['message']) && $this->data['message'] != "") {
            $message->line($this->data['message']);
        }

        if (isset($this->data['lines']) && count($this->data['lines'])) {
            foreach ($this->data['lines'] as $line) {
                $message->line($line);
            }
        }

        if (isset($this->data['action']) && $this->data['action']) {
            $message->action($this->data['action_btn_text'], $this->data['action_url']);
        }


        $message->line($this->data['thanks']);


        if (isset($this->data['attachData'])) {
            $attachment = Excel::raw(new ExportFromArrayExcel($this->data['attachData']['data'], 'effort_upload_error'), BaseExcel::XLSX);
            $message->attachData($attachment,$this->data['attachData']['name']);
        }


        return $message;
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }

    public function failed(\Exception $exception)
    {
        Log::error($exception->getMessage());
        Log::info("Message was sending for: ".$this->data['message']);
        Log::info("Delay in second : ".$this->delay);
    }
}
