<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Checkout\Sessions\Post\PaymentMethodOptions\Card\Restrictions;

use \StripeSDK\Enums\PaymentPagesPrivateCardPaymentMethodOptionsResourceRestrictionsFundingTypesBlocked;
use \TypedArray\TypedMap;

final class FundingTypesBlocked extends TypedMap
{
    protected PaymentPagesPrivateCardPaymentMethodOptionsResourceRestrictionsFundingTypesBlocked $type;
}
