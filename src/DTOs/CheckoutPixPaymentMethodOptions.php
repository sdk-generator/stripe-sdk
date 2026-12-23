<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AmountIncludesIof, SetupFutureUsage3};

final class CheckoutPixPaymentMethodOptions extends DTO
{
    public AmountIncludesIof $amount_includes_iof;

    public ?int $expires_after_seconds;

    public PaymentMethodOptionsMandateOptionsPix $mandate_options;

    public SetupFutureUsage3 $setup_future_usage;
}
