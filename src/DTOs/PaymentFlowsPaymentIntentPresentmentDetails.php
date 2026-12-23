<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PaymentFlowsPaymentIntentPresentmentDetails extends DTO
{
    #[Required]
    public int $presentment_amount;

    #[Required, Length(max: 5000)]
    public string $presentment_currency;
}
