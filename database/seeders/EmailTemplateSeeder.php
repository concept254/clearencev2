<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;

class EmailTemplateSeeder extends Seeder
{
    /** Placeholders: {name} {email} {phone} {location} {reference} {service} {status} {message} {note} {link} {admin_link} {site_name} */
    public function run(): void
    {
        $templates = [
            'admin_new_application' => [
                'New application / enquiry {reference}',
                '<p>A new application was submitted on {site_name}.</p>'
                . '<p><strong>Reference:</strong> {reference}<br><strong>Service:</strong> {service}<br><strong>Name:</strong> {name}<br>'
                . '<strong>Email:</strong> {email}<br><strong>Phone:</strong> {phone}<br><strong>Applying from:</strong> {location}</p>'
                . '<p><strong>Message:</strong><br>{message}</p><p><a href="{admin_link}">Open in the admin</a></p>',
            ],
            'applicant_received' => [
                'We received your application {reference}',
                '<p>Hi {name},</p><p>Thank you for choosing {site_name}. We have received your request for <strong>{service}</strong>.</p>'
                . '<p>Your reference number is <strong>{reference}</strong>. You can follow the progress and upload documents any time in your account:</p>'
                . '<p><a href="{link}">View my application</a></p>',
            ],
            'status_changed' => [
                'Update on your application {reference}: {status}',
                '<p>Hi {name},</p><p>Your application <strong>{reference}</strong> for {service} is now: <strong>{status}</strong>.</p>'
                . '<p>{note}</p><p><a href="{link}">View progress</a></p>',
            ],
            'message_to_applicant' => [
                'New message about your application {reference}',
                '<p>Hi {name},</p><p>You have a new message from the {site_name} team:</p><blockquote>{note}</blockquote>'
                . '<p><a href="{link}">Reply in your account</a></p>',
            ],
            'message_to_admin' => [
                'New message from {name} ({reference})',
                '<p>{name} sent a message about application {reference}:</p><blockquote>{note}</blockquote><p><a href="{admin_link}">Open in the admin</a></p>',
            ],
        ];

        foreach ($templates as $key => [$subject, $body]) {
            EmailTemplate::updateOrCreate(['key' => $key], ['subject' => $subject, 'body' => $body]);
        }
    }
}
