<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentsPrimitivesPaymentRecordsResourcePaymentMethodRevolutPayDetailsResourceFundingResourceFundingCard extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $brand;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    public ?int $exp_month;

    public ?int $exp_year;

    #[Length(max: 5000), NullableField]
    public ?string $funding;

    #[Length(max: 5000), NullableField]
    public ?string $last4;
}
