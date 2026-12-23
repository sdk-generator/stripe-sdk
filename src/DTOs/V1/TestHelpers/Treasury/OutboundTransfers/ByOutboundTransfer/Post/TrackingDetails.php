<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer\Post\TrackingDetails\{
    Ach, UsDomesticWire
};
use \StripeSDK\Enums\Type95;

final class TrackingDetails extends DTO
{
    public Ach $ach;

    #[Required]
    public Type95 $type;

    public UsDomesticWire $us_domestic_wire;
}
