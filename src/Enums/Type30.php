<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type30: string
{
    case Document = 'document';
    case IdNumber = 'id_number';
    case VerificationFlow = 'verification_flow';
}
