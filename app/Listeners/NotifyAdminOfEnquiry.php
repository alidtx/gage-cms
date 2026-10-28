<?php

namespace App\Listeners;

use App\Events\EnquirySubmitted;
use App\Models\User;
use App\Notifications\NewEnquiry;

class NotifyAdminOfEnquiry
{
    public function handle(EnquirySubmitted $event): void
    {
        $admin = User::find(config('enquiries.admin_user_id'));

        if ($admin !== null) {
            $admin->notify(new NewEnquiry($event->enquiry));
        }
    }
}
