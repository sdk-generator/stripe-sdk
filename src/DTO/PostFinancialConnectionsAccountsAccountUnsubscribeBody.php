<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostFinancialConnectionsAccountsAccountUnsubscribeBodyFeatures, StringMap};

final class PostFinancialConnectionsAccountsAccountUnsubscribeBody extends DTO
{
    public StringMap $expand;

    #[Required]
    public PostFinancialConnectionsAccountsAccountUnsubscribeBodyFeatures $features;
}
