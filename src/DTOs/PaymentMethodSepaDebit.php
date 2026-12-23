<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentMethodSepaDebit extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $bank_code;

    #[Length(max: 5000), NullableField]
    public ?string $branch_code;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    public ?SepaDebitGeneratedFrom $generated_from;

    #[Length(max: 5000), NullableField]
    public ?string $last4;
}
