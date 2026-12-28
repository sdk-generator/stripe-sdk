<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Treasury\OutboundPayments\ById\Post\TrackingDetails;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class UsDomesticWire extends DTO
{
    #[Length(max: 5000)]
    public string $chips;

    #[Length(max: 5000)]
    public string $imad;

    #[Length(max: 5000)]
    public string $omad;
}
