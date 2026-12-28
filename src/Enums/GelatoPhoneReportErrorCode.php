<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum GelatoPhoneReportErrorCode: string
{
    case PhoneUnverifiedOther = 'phone_unverified_other';
    case PhoneVerificationDeclined = 'phone_verification_declined';
}
