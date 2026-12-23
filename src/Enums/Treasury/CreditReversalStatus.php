<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Treasury;

enum CreditReversalStatus: string
{
    case Canceled = 'canceled';
    case Posted = 'posted';
    case Processing = 'processing';
}
