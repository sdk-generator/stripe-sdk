<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TreasuryInboundTransfer;
use \TypedArray\TypedCollection;

final class GetTreasuryInboundTransfersResponse200Data extends TypedCollection
{
    protected TreasuryInboundTransfer $type;
}
