<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Treasury\DebitReversals;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByDebitReversal extends UriParams
{
    #[Length(max: 5000)]
    public string $debit_reversal;
}
