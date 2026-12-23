<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Treasury\OutboundPayment;
use \TypedArray\TypedCollection;

final class GetTreasuryOutboundPaymentsResponse200Data extends TypedCollection
{
    protected OutboundPayment $type;
}
