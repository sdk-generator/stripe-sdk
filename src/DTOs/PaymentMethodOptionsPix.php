<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodOptionsPixAmountIncludesIof, PaymentMethodOptionsPixSetupFutureUsage};

final class PaymentMethodOptionsPix extends DTO
{
    public PaymentMethodOptionsPixAmountIncludesIof $amount_includes_iof;

    public ?int $expires_after_seconds;

    public ?int $expires_at;

    public PaymentMethodOptionsMandateOptionsPix $mandate_options;

    public PaymentMethodOptionsPixSetupFutureUsage $setup_future_usage;
}
