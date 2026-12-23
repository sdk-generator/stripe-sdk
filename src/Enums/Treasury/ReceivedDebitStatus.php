<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Treasury;

enum ReceivedDebitStatus: string
{
    case Failed = 'failed';
    case Succeeded = 'succeeded';
}
