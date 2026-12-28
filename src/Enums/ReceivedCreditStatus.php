<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ReceivedCreditStatus: string
{
    case Failed = 'failed';
    case Succeeded = 'succeeded';
}
