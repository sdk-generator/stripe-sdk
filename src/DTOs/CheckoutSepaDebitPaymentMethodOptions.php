<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutSepaDebitPaymentMethodOptionsSetupFutureUsage;

final class CheckoutSepaDebitPaymentMethodOptions extends DTO
{
    public CheckoutPaymentMethodOptionsMandateOptionsSepaDebit $mandate_options;

    public CheckoutSepaDebitPaymentMethodOptionsSetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;
}
