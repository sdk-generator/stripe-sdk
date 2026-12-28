<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\FinancialConnections\Accounts\ByAccount;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Owners extends UriParams
{
    #[Length(max: 5000)]
    public string $account;
}
