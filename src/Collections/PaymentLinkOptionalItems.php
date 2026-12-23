<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentLinksResourceOptionalItem;
use \TypedArray\TypedCollection;

final class PaymentLinkOptionalItems extends TypedCollection
{
    protected PaymentLinksResourceOptionalItem $type;
}
