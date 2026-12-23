<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Network4;

final class TreasuryOutboundPaymentsResourceOutboundPaymentResourceTrackingDetails extends DTO
{
    public TreasuryOutboundPaymentsResourceAchTrackingDetails $ach;

    #[Required]
    public Network4 $type;

    public TreasuryOutboundPaymentsResourceUsDomesticWireTrackingDetails $us_domestic_wire;
}
