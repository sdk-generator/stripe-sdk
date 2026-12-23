<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PaymentPagesCheckoutSessionCustomFieldsOption;
use \TypedArray\TypedCollection;

final class PaymentPagesCheckoutSessionCustomFieldsDropdownOptions extends TypedCollection
{
    protected PaymentPagesCheckoutSessionCustomFieldsOption $type;
}
