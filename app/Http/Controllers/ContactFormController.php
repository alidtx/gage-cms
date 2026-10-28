<?php

namespace App\Http\Controllers;

use App\Events\EnquirySubmitted;
use App\Http\Requests\StoreContactSubmissionRequest;
use App\Models\ContactSubmission;
use App\Models\PageContent;
use App\Services\FrontendHero;
use App\Services\FrontendSeo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ContactFormController extends Controller
{
    public function create(FrontendHero $heroes, FrontendSeo $seo): View
    {
        $pageMap = PageContent::where('page', 'contact')->where('is_active', true)->first()?->content['map'] ?? null;

        return view('frontend.pages.contact', ['pageMap' => $pageMap, 'heroContent' => $heroes->forPage('contact'), 'pageSeo' => $seo->forPage('contact', [
            'title' => 'Contact GAGE | Request a Quote',
            'description' => 'Contact GAGE for security, fire safety, training and technology enquiries across the Maldives.',
        ])]);
    }

    public function success(Request $request, FrontendSeo $seo): View|RedirectResponse
    {
        $confirmation = $request->session()->get('contact_confirmation');
        if (! is_array($confirmation)) {
            return to_route('contact.create');
        }

        return view('frontend.pages.form-success', [
            'confirmation' => $confirmation,
            'pageSeo' => $seo->forPage('form_success', ['title' => 'Enquiry Sent | GAGE']),
        ]);
    }

    public function store(StoreContactSubmissionRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['full_name', 'email_address', 'phone_number', 'subject', 'message']);
        if ($request->validated('enquiry_type') === 'quote') {
            $companies = ['security' => 'GAGE Security', 'fire' => 'GAGE Fire Safety', 'training' => 'GAGE Training Institute', 'technology' => 'GAGE Technology', 'unsure' => 'Help choosing a company'];
            $services = ['security' => 'Security services', 'fire' => 'Fire safety', 'training' => 'Training programmes', 'technology' => 'Technology solutions', 'other' => 'Other / not sure'];
            $methods = ['either' => 'Phone or email', 'phone' => 'Phone', 'email' => 'Email'];
            $company = $companies[$request->validated('gage_company')];
            $data['subject'] = 'Quote enquiry — '.$company;
            $data['message'] .= "\n\nEnquiry details\n"
                .'Company / property: '.($request->validated('company') ?: 'Not provided')."\n"
                .'GAGE company: '.$company."\n"
                .'Service of interest: '.($services[$request->validated('service')] ?? 'Not specified')."\n"
                .'Island / atoll: '.($request->validated('island') ?: 'Not provided')."\n"
                .'Preferred contact method: '.($methods[$request->validated('contact_method')] ?? 'Phone or email')."\n"
                .'Consent to contact and handling of details: Yes';
        }
        $submission = DB::transaction(function () use ($data): ContactSubmission {
            $submission = ContactSubmission::create($data);
            EnquirySubmitted::dispatch($submission);

            return $submission;
        });
        $request->session()->put('contact_confirmation', [
            'reference' => 'GAGE-'.str_pad((string) $submission->id, 6, '0', STR_PAD_LEFT),
            'company' => $company ?? 'GAGE',
            'service' => $services[$request->validated('service')] ?? 'General enquiry',
            'email' => $submission->email_address,
        ]);

        return to_route('contact.success');
    }
}
