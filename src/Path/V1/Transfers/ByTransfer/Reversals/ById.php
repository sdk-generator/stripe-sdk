<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Transfers\ByTransfer\Reversals;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ById extends UriParams
{
    #[Length(max: 5000)]
    public string $id;

    #[Length(max: 5000)]
    public string $transfer;
}
