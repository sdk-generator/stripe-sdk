<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Tax;

enum TransactionLineItemType: string
{
    case Reversal = 'reversal';
    case Transaction = 'transaction';
}
