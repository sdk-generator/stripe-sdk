<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Issuing\Cards\Get;

enum QueryType: string
{
    case Physical = 'physical';
    case Virtual = 'virtual';
}
