<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Network4;

final class PostTestHelpersTreasuryOutboundPaymentsIdBodyTrackingDetails extends DTO
{
    public PostTestHelpersTreasuryOutboundPaymentsIdBodyTrackingDetailsAch $ach;

    #[Required]
    public Network4 $type;

    public PostTestHelpersTreasuryOutboundPaymentsIdBodyTrackingDetailsUsDomesticWire $us_domestic_wire;
}
