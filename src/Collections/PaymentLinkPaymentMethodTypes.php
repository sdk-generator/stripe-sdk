<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentLinkPaymentMethodTypesItem;
use \TypedArray\TypedCollection;

final class PaymentLinkPaymentMethodTypes extends TypedCollection
{
    protected PaymentLinkPaymentMethodTypesItem $type;
}
