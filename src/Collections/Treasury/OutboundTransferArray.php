<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Treasury;

use \StripeSDK\DTOs\Treasury\OutboundTransfer;
use \TypedArray\TypedCollection;

final class OutboundTransferArray extends TypedCollection
{
    protected OutboundTransfer $type;
}
