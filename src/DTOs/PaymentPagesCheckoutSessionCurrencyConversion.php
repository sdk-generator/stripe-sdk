<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PaymentPagesCheckoutSessionCurrencyConversion extends DTO
{
    #[Required]
    public int $amount_subtotal;

    #[Required]
    public int $amount_total;

    #[Required]
    public string $fx_rate;

    #[Required, Length(max: 5000)]
    public string $source_currency;
}
