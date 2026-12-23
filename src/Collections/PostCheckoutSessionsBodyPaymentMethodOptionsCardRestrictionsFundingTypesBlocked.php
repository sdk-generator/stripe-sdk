<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\FundingTypesBlocked;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyPaymentMethodOptionsCardRestrictionsFundingTypesBlocked extends TypedMap
{
    protected FundingTypesBlocked $type;
}
