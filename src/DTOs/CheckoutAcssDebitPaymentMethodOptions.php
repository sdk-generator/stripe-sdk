<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Currency, SetupFutureUsage, VerificationMethod};

final class CheckoutAcssDebitPaymentMethodOptions extends DTO
{
    public Currency $currency;

    public CheckoutAcssDebitMandateOptions $mandate_options;

    public SetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;

    public VerificationMethod $verification_method;
}
