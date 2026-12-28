<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\TestHelpers\Issuing\Transactions\ByTransaction;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Refund extends UriParams
{
    #[Length(max: 5000)]
    public string $transaction;
}
