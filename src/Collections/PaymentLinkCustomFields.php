<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PaymentLinksResourceCustomFields;
use \TypedArray\TypedCollection;

final class PaymentLinkCustomFields extends TypedCollection
{
    protected PaymentLinksResourceCustomFields $type;
}
