<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TreasuryOutboundTransfer;
use \TypedArray\TypedCollection;

final class GetTreasuryOutboundTransfersResponse200Data extends TypedCollection
{
    protected TreasuryOutboundTransfer $type;
}
