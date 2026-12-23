<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Network4;

final class TreasuryOutboundTransfersResourceOutboundTransferResourceTrackingDetails extends DTO
{
    public TreasuryOutboundTransfersResourceAchTrackingDetails $ach;

    #[Required]
    public Network4 $type;

    public TreasuryOutboundTransfersResourceUsDomesticWireTrackingDetails $us_domestic_wire;
}
