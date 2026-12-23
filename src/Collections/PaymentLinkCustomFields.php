<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentLinksResourceCustomFields;
use \TypedArray\TypedCollection;

final class PaymentLinkCustomFields extends TypedCollection
{
    protected PaymentLinksResourceCustomFields $type;
}
