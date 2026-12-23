<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentMethodDetailsCardWalletVisaCheckout extends DTO
{
    public ?Address $billing_address;

    #[Length(max: 5000), NullableField]
    public ?string $email;

    #[Length(max: 5000), NullableField]
    public ?string $name;

    public ?Address $shipping_address;
}
