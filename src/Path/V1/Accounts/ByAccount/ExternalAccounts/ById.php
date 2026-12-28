<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Accounts\ByAccount\ExternalAccounts;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ById extends UriParams
{
    #[Length(max: 5000)]
    public string $account;

    public string $id;
}
