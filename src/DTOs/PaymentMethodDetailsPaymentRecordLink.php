<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentMethodDetailsPaymentRecordLink extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $country;

    #[Length(max: 5000)]
    public string $funding_source_group;
}
