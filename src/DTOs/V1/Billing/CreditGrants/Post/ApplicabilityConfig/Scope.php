<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\CreditGrants\Post\ApplicabilityConfig;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Billing\CreditGrants\Post\ApplicabilityConfig\Scope\Prices;
use \StripeSDK\Enums\PriceType;

final class Scope extends DTO
{
    public PriceType $price_type;

    public Prices $prices;
}
