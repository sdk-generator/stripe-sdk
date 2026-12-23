<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostFinancialConnectionsAccountsAccountSubscribeBodyFeatures, StringMap};

final class PostFinancialConnectionsAccountsAccountSubscribeBody extends DTO
{
    public StringMap $expand;

    #[Required]
    public PostFinancialConnectionsAccountsAccountSubscribeBodyFeatures $features;
}
