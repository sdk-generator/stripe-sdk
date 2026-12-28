<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Sources\BySource\SourceTransactions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class BySourceTransaction extends UriParams
{
    #[Length(max: 5000)]
    public string $source;

    #[Length(max: 5000)]
    public string $source_transaction;
}
