<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\CreditGrants\Post\ApplicabilityConfig;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostBillingCreditGrantsBodyApplicabilityConfigScopePrices;
use \StripeSDK\Enums\V1\Billing\CreditGrants\Post\ApplicabilityConfig\ScopePriceType;

final class Scope extends DTO
{
    public ScopePriceType $price_type;

    public PostBillingCreditGrantsBodyApplicabilityConfigScopePrices $prices;
}
