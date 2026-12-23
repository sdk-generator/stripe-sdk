<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TreasuryOutboundPayment;
use \TypedArray\TypedCollection;

final class GetTreasuryOutboundPaymentsResponse200Data extends TypedCollection
{
    protected TreasuryOutboundPayment $type;
}
