<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentMethodDetailsWechatPay extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    #[Length(max: 5000)]
    public string $location;

    #[Length(max: 5000)]
    public string $reader;

    #[Length(max: 5000), NullableField]
    public ?string $transaction_id;
}
