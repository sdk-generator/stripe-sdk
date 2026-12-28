<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodDetailsKrCardBrand;

final class PaymentMethodDetailsKrCard extends DTO
{
    public ?PaymentMethodDetailsKrCardBrand $brand;

    #[Length(max: 5000), NullableField]
    public ?string $buyer_id;

    #[Length(max: 4), NullableField]
    public ?string $last4;

    #[Length(max: 5000), NullableField]
    public ?string $transaction_id;
}
