<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Identity\VerificationSessions\BySession\Post\Options\Document;

enum Option1AllowedTypes: string
{
    case DrivingLicense = 'driving_license';
    case IdCard = 'id_card';
    case Passport = 'passport';
}
