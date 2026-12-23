<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\Card;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostCheckoutSessionsBodyPaymentMethodOptionsCardRestrictionsBrandsBlocked,
    PostCheckoutSessionsBodyPaymentMethodOptionsCardRestrictionsFundingTypesBlocked
};

final class Restrictions extends DTO
{
    public PostCheckoutSessionsBodyPaymentMethodOptionsCardRestrictionsBrandsBlocked $brands_blocked;

    public PostCheckoutSessionsBodyPaymentMethodOptionsCardRestrictionsFundingTypesBlocked $funding_types_blocked;
}
