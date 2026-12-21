<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case Received = 'received';
    case DocumentsRequested = 'documents_requested';
    case DocumentsVerified = 'documents_verified';
    case Submitted = 'submitted';
    case Processing = 'processing';
    case CertificateReady = 'certificate_ready';
    case Dispatched = 'dispatched';
    case Completed = 'completed';
    case OnHold = 'on_hold';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Received => 'Application received',
            self::DocumentsRequested => 'Documents requested',
            self::DocumentsVerified => 'Documents verified',
            self::Submitted => 'Submitted to authority',
            self::Processing => 'Processing',
            self::CertificateReady => 'Certificate ready',
            self::Dispatched => 'Dispatched / couriered',
            self::Completed => 'Completed',
            self::OnHold => 'On hold',
            self::Cancelled => 'Cancelled',
        };
    }

    /** Tailwind colour family used for badges. */
    public function color(): string
    {
        return match ($this) {
            self::Received => 'sky',
            self::DocumentsRequested, self::OnHold => 'amber',
            self::DocumentsVerified, self::Submitted, self::Processing => 'blue',
            self::CertificateReady, self::Dispatched, self::Completed => 'green',
            self::Cancelled => 'red',
        };
    }

    /** The ordered happy-path steps shown on the applicant timeline. */
    public static function timeline(): array
    {
        return [
            self::Received, self::DocumentsVerified, self::Submitted,
            self::Processing, self::CertificateReady, self::Dispatched, self::Completed,
        ];
    }
}
