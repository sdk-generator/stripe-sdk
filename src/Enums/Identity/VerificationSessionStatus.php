<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Identity;

enum VerificationSessionStatus: string
{
    case Canceled = 'canceled';
    case Processing = 'processing';
    case RequiresInput = 'requires_input';
    case Verified = 'verified';
}
