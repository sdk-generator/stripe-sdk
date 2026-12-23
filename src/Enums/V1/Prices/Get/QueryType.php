<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Prices\Get;

enum QueryType: string
{
    case OneTime = 'one_time';
    case Recurring = 'recurring';
}
