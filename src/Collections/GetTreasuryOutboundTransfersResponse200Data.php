<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Treasury\OutboundTransfer;
use \TypedArray\TypedCollection;

final class GetTreasuryOutboundTransfersResponse200Data extends TypedCollection
{
    protected OutboundTransfer $type;
}
