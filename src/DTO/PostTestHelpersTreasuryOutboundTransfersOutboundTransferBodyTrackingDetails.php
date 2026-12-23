<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Network4;

final class PostTestHelpersTreasuryOutboundTransfersOutboundTransferBodyTrackingDetails extends DTO
{
    public PostTestHelpersTreasuryOutboundTransfersOutboundTransferBodyTrackingDetailsAch $ach;

    #[Required]
    public Network4 $type;

    public PostTestHelpersTreasuryOutboundTransfersOutboundTransferBodyTrackingDetailsUsDomesticWire $us_domestic_wire;
}
