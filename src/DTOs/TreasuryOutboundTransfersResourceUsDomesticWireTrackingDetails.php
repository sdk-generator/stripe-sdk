<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class TreasuryOutboundTransfersResourceUsDomesticWireTrackingDetails extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $chips;

    #[Length(max: 5000), NullableField]
    public ?string $imad;

    #[Length(max: 5000), NullableField]
    public ?string $omad;
}
