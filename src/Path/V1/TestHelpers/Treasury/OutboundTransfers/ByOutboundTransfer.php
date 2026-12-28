<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\TestHelpers\Treasury\OutboundTransfers;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByOutboundTransfer extends UriParams
{
    #[Length(max: 5000)]
    public string $outbound_transfer;
}
