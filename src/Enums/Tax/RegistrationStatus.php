<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Tax;

enum RegistrationStatus: string
{
    case Active = 'active';
    case Expired = 'expired';
    case Scheduled = 'scheduled';
}
