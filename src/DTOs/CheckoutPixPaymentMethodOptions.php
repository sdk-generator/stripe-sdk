<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutPixPaymentMethodOptionsAmountIncludesIof, CheckoutPixPaymentMethodOptionsSetupFutureUsage
};

final class CheckoutPixPaymentMethodOptions extends DTO
{
    public CheckoutPixPaymentMethodOptionsAmountIncludesIof $amount_includes_iof;

    public ?int $expires_after_seconds;

    public PaymentMethodOptionsMandateOptionsPix $mandate_options;

    public CheckoutPixPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
