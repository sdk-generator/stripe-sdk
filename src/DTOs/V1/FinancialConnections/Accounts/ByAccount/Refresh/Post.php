<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\FinancialConnections\Accounts\ByAccount\Refresh;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostFinancialConnectionsAccountsAccountRefreshBodyFeatures, StringMap};

final class Post extends DTO
{
    public StringMap $expand;

    #[Required]
    public PostFinancialConnectionsAccountsAccountRefreshBodyFeatures $features;
}
