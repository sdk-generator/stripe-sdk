<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\Card;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Checkout\Sessions\Post\PaymentMethodOptions\Card\Restrictions\{
    BrandsBlocked, FundingTypesBlocked
};

final class Restrictions extends DTO
{
    public BrandsBlocked $brands_blocked;

    public FundingTypesBlocked $funding_types_blocked;
}
