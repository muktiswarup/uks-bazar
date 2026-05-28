<?php

namespace App\Notifications\Vendor;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
{
    use Queueable;

    protected $orderId;
    protected $orderNo;
    protected $customerName;
    protected $items;

    /**
     * Create a new notification instance.
     */
    public function __construct($orderId, $orderNo, $customerName, $items)
    {
        $this->orderId = $orderId;
        $this->orderNo = $orderNo;
        $this->customerName = $customerName;
        $this->items = $items;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'order_id'      => $this->orderId,
            'order_no'      => $this->orderNo,
            'customer_name' => $this->customerName,
            'items'         => $this->items, // Detailed items for THIS vendor
            'message'       => "You have a new order: #{$this->orderNo} from {$this->customerName}"
        ];
    }
}
