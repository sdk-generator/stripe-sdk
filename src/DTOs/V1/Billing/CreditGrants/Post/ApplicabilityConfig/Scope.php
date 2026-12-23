<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\CreditGrants\Post\ApplicabilityConfig;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostBillingCreditGrantsBodyApplicabilityConfigScopePrices;
use \StripeSDK\Enums\PriceType;

final class Scope extends DTO
{
    public PriceType $price_type;

    public PostBillingCreditGrantsBodyApplicabilityConfigScopePrices $prices;
}
