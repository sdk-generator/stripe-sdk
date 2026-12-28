<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentLinksResourceOptionalItem;
use \TypedArray\TypedCollection;

final class PaymentLinksResourceOptionalItemArray extends TypedCollection
{
    protected PaymentLinksResourceOptionalItem $type;
}
