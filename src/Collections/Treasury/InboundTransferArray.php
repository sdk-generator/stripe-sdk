<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Treasury;

use \StripeSDK\DTOs\Treasury\InboundTransfer;
use \TypedArray\TypedCollection;

final class InboundTransferArray extends TypedCollection
{
    protected InboundTransfer $type;
}
