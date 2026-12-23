<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxBehavior2;

final class PostCheckoutSessionsBodyShippingOptionsItemShippingRateDataFixedAmountCurrencyOptionsItem extends DTO
{
    #[Required]
    public int $amount;

    public TaxBehavior2 $tax_behavior;
}
