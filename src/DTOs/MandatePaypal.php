<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class MandatePaypal extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $billing_agreement_id;

    #[Length(max: 5000), NullableField]
    public ?string $payer_id;
}
