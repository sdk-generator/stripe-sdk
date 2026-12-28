<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Treasury;

use \StripeSDK\DTOs\Treasury\OutboundPayment;
use \TypedArray\TypedCollection;

final class OutboundPaymentArray extends TypedCollection
{
    protected OutboundPayment $type;
}
