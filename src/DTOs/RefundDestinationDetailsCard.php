<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RefundDestinationDetailsCardType;

final class RefundDestinationDetailsCard extends DTO
{
    #[Length(max: 5000)]
    public string $reference;

    #[Length(max: 5000)]
    public string $reference_status;

    #[Length(max: 5000)]
    public string $reference_type;

    #[Required]
    public RefundDestinationDetailsCardType $type;
}
