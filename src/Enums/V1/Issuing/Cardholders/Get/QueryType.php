<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Issuing\Cardholders\Get;

enum QueryType: string
{
    case Company = 'company';
    case Individual = 'individual';
}
