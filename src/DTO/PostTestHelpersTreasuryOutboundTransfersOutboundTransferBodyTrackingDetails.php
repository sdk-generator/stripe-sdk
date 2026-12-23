<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type95;

final class PostTestHelpersTreasuryOutboundTransfersOutboundTransferBodyTrackingDetails extends DTO
{
    public PostTestHelpersTreasuryOutboundTransfersOutboundTransferBodyTrackingDetailsAch $ach;

    #[Required]
    public Type95 $type;

    public PostTestHelpersTreasuryOutboundTransfersOutboundTransferBodyTrackingDetailsUsDomesticWire $us_domestic_wire;
}
