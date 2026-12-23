<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Treasury\InboundTransfer;
use \TypedArray\TypedCollection;

final class GetTreasuryInboundTransfersResponse200Data extends TypedCollection
{
    protected InboundTransfer $type;
}
