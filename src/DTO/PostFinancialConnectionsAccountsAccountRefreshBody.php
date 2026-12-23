<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostFinancialConnectionsAccountsAccountRefreshBodyFeatures, StringMap};

final class PostFinancialConnectionsAccountsAccountRefreshBody extends DTO
{
    public StringMap $expand;

    #[Required]
    public PostFinancialConnectionsAccountsAccountRefreshBodyFeatures $features;
}
