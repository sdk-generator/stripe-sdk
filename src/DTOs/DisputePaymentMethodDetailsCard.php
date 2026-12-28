<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\DisputePaymentMethodDetailsCardCaseType;

final class DisputePaymentMethodDetailsCard extends DTO
{
    #[Required, Length(max: 5000)]
    public string $brand;

    #[Required]
    public DisputePaymentMethodDetailsCardCaseType $case_type;

    #[Required, Length(max: 5000)]
    public string $network;

    #[Length(max: 5000), NullableField]
    public ?string $network_reason_code;
}
