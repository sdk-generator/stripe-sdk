<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Treasury\InboundTransfers\Get;

enum QueryStatus: string
{
    case Canceled = 'canceled';
    case Failed = 'failed';
    case Processing = 'processing';
    case Succeeded = 'succeeded';
}
