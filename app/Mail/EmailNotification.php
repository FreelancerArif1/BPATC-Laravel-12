<?php

namespace App\Mail;

use App\Models\Deposit;
use App\Models\Order;
use App\Models\User;
use Helper;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmailNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $data;
    public $subjects = [
        1 => 'Deposit Added',
        2 => 'Deposit Declined',
        3 => 'Account Activated',
        4 => 'Account Deactivated',
        5 => 'Truck Type Changed',
        6 => 'Truck Added',
        7 => 'Dispatcher Start Trip',
        8 => 'Dispatcher Complete Trip',
        9 => 'Dispatcher Reassigned You',
        10 => 'New Order Request',
        11 => 'Less Wallet Amount',
        12 => 'Driver assigned',
        13 => 'Order cancelled',
        14 => 'Order added',
        15 => 'Fare Revised',
        16 => 'Pickup Location Changed',
        17 => 'Drop Location Changed',
        18 => 'Start trip',
        19 => 'Order OTP',
        20 => 'Deposit added',
        21 => 'Order added',
        22 => 'Order accepted',
        23 => 'Trip accepted',
        24 => 'Trip started',
        25 => 'Trip completed',
        26 => 'Order Declined',
        27 => 'Order Declined',
    ];

    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $actor = User::find($this->data['actor_id']);
        $recipient = User::find($this->data['recipient_id']);
        $action = $this->data['action'];

        if (array_key_exists($action, $this->subjects)) {
            $subject = $this->subjects[$action];
        } else {
            $subject = 'Default Subject';
        }

        $data = [
            'actor' => $actor,
            'recipient' => $recipient,
            'action' => $action,
        ];

        if (isset($this->data['deposit_id'])) {
            $deposit = Deposit::find($this->data['deposit_id']);
            $data['deposit'] = $deposit;
        }
        if (isset($this->data['order_id'])) {
            $order = Order::find($this->data['order_id']);
            $data['order'] = $order;
        }

        return $this->view('mails.default', $data)->subject($subject . ' - ' . Helper::getSettings('application_name'));
    }
}
