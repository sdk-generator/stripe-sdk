<?php
declare(strict_types=1);

namespace StripeSDK\Collections\PaymentLink;

use \StripeSDK\Enums\PaymentLinkPaymentMethodTypes;
use \TypedArray\TypedCollection;

final class PaymentMethodTypes extends TypedCollection
{
    protected PaymentLinkPaymentMethodTypes $type;
}
