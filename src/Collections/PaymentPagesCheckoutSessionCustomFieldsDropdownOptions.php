<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentPagesCheckoutSessionCustomFieldsOption;
use \TypedArray\TypedCollection;

final class PaymentPagesCheckoutSessionCustomFieldsDropdownOptions extends TypedCollection
{
    protected PaymentPagesCheckoutSessionCustomFieldsOption $type;
}
