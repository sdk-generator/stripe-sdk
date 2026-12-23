<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\FundingTypesBlocked;
use \TypedArray\TypedCollection;

final class PaymentPagesPrivateCardPaymentMethodOptionsResourceRestrictionsFundingTypesBlocked extends TypedCollection
{
    protected FundingTypesBlocked $type;
}
