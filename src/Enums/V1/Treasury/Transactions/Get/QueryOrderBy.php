<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Treasury\Transactions\Get;

enum QueryOrderBy: string
{
    case Created = 'created';
    case PostedAt = 'posted_at';
}
