<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentFlowsAmountDetailsResourceErrorCode;

final class PaymentFlowsAmountDetailsResourceError extends DTO
{
    public ?PaymentFlowsAmountDetailsResourceErrorCode $code;

    #[Length(max: 5000), NullableField]
    public ?string $message;
}
