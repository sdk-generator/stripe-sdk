<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Treasury\OutboundTransfers\ByOutboundTransfer;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Cancel extends UriParams
{
    #[Length(max: 5000)]
    public string $outbound_transfer;
}
