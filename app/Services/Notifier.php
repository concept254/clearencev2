<?php

namespace App\Services;

use App\Mail\TemplatedMail;
use App\Models\Application;
use App\Models\ApplicationMessage;
use App\Models\EmailTemplate;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;

/** Sends the admin-editable emails. A mail failure never breaks the request. */
class Notifier
{
    public function applicationReceived(Application $a): void
    {
        $vars = $this->vars($a);
        $this->send('admin_new_application', Setting::get('enquiry_notify_email') ?: Setting::get('email'), $vars);
        $this->send('applicant_received', $a->email, $vars);
    }

    public function statusChanged(Application $a, ?string $note = null): void
    {
        $this->send('status_changed', $a->email, $this->vars($a) + ['note' => $note ?: '']);
    }

    public function messageToApplicant(Application $a, ApplicationMessage $m): void
    {
        $this->send('message_to_applicant', $a->email, $this->vars($a) + ['note' => $m->body]);
    }

    public function messageToAdmin(Application $a, ApplicationMessage $m): void
    {
        $this->send('message_to_admin', Setting::get('enquiry_notify_email') ?: Setting::get('email'), $this->vars($a) + ['note' => $m->body]);
    }

    private function vars(Application $a): array
    {
        $a->loadMissing('service');

        return [
            'site_name' => Setting::get('site_name', 'Clearance Central'),
            'name' => $a->full_name,
            'email' => $a->email,
            'phone' => $a->phone ?? '',
            'location' => $a->location ?? '',
            'reference' => $a->reference,
            'service' => $a->service?->title ?? ($a->subject ?: 'General enquiry'),
            'status' => $a->status->label(),
            'message' => $a->message ?? '',
            'note' => '',
            'link' => url('/portal/applications/' . $a->id),
            'admin_link' => url('/admin/applications/' . $a->id),
        ];
    }

    private function send(string $key, ?string $to, array $vars): void
    {
        if (! $to) {
            return;
        }
        try {
            $rendered = EmailTemplate::render($key, $vars);
            if ($rendered) {
                Mail::to($to)->send(new TemplatedMail($rendered[0], $rendered[1]));
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
