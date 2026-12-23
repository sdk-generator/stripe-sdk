<?php
declare(strict_types=1);

namespace StripeSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class SourceSourceTransactionPath extends UriParams
{
    #[Required, Length(max: 5000)]
    public string $source;

    #[Required, Length(max: 5000)]
    public string $source_transaction;
}
