<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentPagesCheckoutSessionCustomFieldsOption;
use \TypedArray\TypedCollection;

final class PaymentPagesCheckoutSessionCustomFieldsOptionArray extends TypedCollection
{
    protected PaymentPagesCheckoutSessionCustomFieldsOption $type;
}
