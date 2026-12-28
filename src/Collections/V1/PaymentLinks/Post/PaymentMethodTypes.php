<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentLinks\Post;

use \StripeSDK\Enums\PaymentLinkPaymentMethodTypes;
use \TypedArray\TypedMap;

final class PaymentMethodTypes extends TypedMap
{
    protected PaymentLinkPaymentMethodTypes $type;
}
