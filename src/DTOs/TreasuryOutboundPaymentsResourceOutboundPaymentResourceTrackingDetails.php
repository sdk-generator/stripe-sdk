<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type95;

final class TreasuryOutboundPaymentsResourceOutboundPaymentResourceTrackingDetails extends DTO
{
    public TreasuryOutboundPaymentsResourceAchTrackingDetails $ach;

    #[Required]
    public Type95 $type;

    public TreasuryOutboundPaymentsResourceUsDomesticWireTrackingDetails $us_domestic_wire;
}
