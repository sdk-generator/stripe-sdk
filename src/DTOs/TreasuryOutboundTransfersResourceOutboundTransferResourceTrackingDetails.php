<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TreasuryOutboundTransfersResourceOutboundTransferResourceTrackingDetailsType;

final class TreasuryOutboundTransfersResourceOutboundTransferResourceTrackingDetails extends DTO
{
    public TreasuryOutboundTransfersResourceAchTrackingDetails $ach;

    #[Required]
    public TreasuryOutboundTransfersResourceOutboundTransferResourceTrackingDetailsType $type;

    public TreasuryOutboundTransfersResourceUsDomesticWireTrackingDetails $us_domestic_wire;
}
