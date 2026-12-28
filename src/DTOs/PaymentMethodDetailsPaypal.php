<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentMethodDetailsPaypal extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $country;

    #[Length(max: 5000), NullableField]
    public ?string $payer_email;

    #[Length(max: 5000), NullableField]
    public ?string $payer_id;

    #[Length(max: 5000), NullableField]
    public ?string $payer_name;

    public ?PaypalSellerProtection $seller_protection;

    #[Length(max: 5000), NullableField]
    public ?string $transaction_id;
}
