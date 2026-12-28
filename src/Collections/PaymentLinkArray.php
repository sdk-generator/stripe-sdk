<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentLink;
use \TypedArray\TypedCollection;

final class PaymentLinkArray extends TypedCollection
{
    protected PaymentLink $type;
}
