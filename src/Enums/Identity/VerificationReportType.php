<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Identity;

enum VerificationReportType: string
{
    case Document = 'document';
    case IdNumber = 'id_number';
    case VerificationFlow = 'verification_flow';
}
