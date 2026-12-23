<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class SetupAttemptPaymentMethodDetailsCardChecks extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $address_line1_check;

    #[Length(max: 5000), NullableField]
    public ?string $address_postal_code_check;

    #[Length(max: 5000), NullableField]
    public ?string $cvc_check;
}
