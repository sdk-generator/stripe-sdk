<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Tax;

enum TransactionType: string
{
    case Reversal = 'reversal';
    case Transaction = 'transaction';
}
