<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\TaxBehavior2;

final class PostShippingRatesShippingRateTokenBody extends DTO
{
    public bool $active;

    public StringMap $expand;

    public PostShippingRatesShippingRateTokenBodyFixedAmount $fixed_amount;

    public string|stdClass $metadata;

    public TaxBehavior2 $tax_behavior;
}
