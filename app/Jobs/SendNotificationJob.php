<?php
namespace App\Jobs;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Mail;

class SendNotificationJob implements ShouldQueue {
    use Dispatchable, Queueable;

    public $email;

    public function __construct($email) {
        $this->email = $email;
    }

    public function handle() {
        Mail::raw('Notification message', function($m){
            $m->to($this->email)->subject('Notification');
        });
    }
}
