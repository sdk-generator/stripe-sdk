<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodNaverPayFunding;

final class PaymentMethodNaverPay extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $buyer_id;

    #[Required]
    public PaymentMethodNaverPayFunding $funding;
}
