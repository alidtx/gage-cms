<?php

namespace App\Events;

use App\Models\ContactSubmission;
use App\Models\TrainingEnquiry;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EnquirySubmitted
{
    use Dispatchable, SerializesModels;

    public function __construct(public ContactSubmission|TrainingEnquiry $enquiry) {}
}
