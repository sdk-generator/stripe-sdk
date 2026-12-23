<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\FinancialConnections\Accounts\ByAccount\Unsubscribe;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostFinancialConnectionsAccountsAccountUnsubscribeBodyFeatures, StringMap};

final class Post extends DTO
{
    public StringMap $expand;

    #[Required]
    public PostFinancialConnectionsAccountsAccountUnsubscribeBodyFeatures $features;
}
