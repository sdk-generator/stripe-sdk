<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Treasury\FinancialAccounts\ByFinancialAccount;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Features extends UriParams
{
    #[Length(max: 5000)]
    public string $financial_account;
}
