<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type95;

final class PostTestHelpersTreasuryOutboundPaymentsIdBodyTrackingDetails extends DTO
{
    public PostTestHelpersTreasuryOutboundPaymentsIdBodyTrackingDetailsAch $ach;

    #[Required]
    public Type95 $type;

    public PostTestHelpersTreasuryOutboundPaymentsIdBodyTrackingDetailsUsDomesticWire $us_domestic_wire;
}
