<?php

namespace App\Enums;

enum MerchantApplicationStatus: string
{
    case PendingVerification = 'pending_verification';
    case InSurvey = 'in_survey';
    case NeedsRevision = 'needs_revision';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::PendingVerification => 'Menunggu Verifikasi',
            self::InSurvey => 'Dalam Proses Survei',
            self::NeedsRevision => 'Perlu Perbaikan',
            self::Approved => 'Disetujui',
            self::Rejected => 'Ditolak',
        };
    }
}
