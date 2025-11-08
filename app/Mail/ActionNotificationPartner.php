<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Action;

class ActionNotificationPartner extends Mailable
{
    use Queueable, SerializesModels;

    public Action $action;

    public function __construct(Action $action)
    {
        $this->action = $action;
    }

    public function build()
    {
        return $this->markdown('emails.actions.partner')
            ->subject('Action taken on a Debt');
    }
}
