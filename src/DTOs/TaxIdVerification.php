<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxIdVerificationStatus;

final class TaxIdVerification extends DTO
{
    #[Required]
    public TaxIdVerificationStatus $status;

    #[Length(max: 5000), NullableField]
    public ?string $verified_address;

    #[Length(max: 5000), NullableField]
    public ?string $verified_name;
}
