<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Treasury;

enum InboundTransferStatus: string
{
    case Canceled = 'canceled';
    case Failed = 'failed';
    case Processing = 'processing';
    case Succeeded = 'succeeded';
}
