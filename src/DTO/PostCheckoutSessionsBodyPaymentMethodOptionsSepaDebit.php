<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage;

final class PostCheckoutSessionsBodyPaymentMethodOptionsSepaDebit extends DTO
{
    public PostCheckoutSessionsBodyPaymentMethodOptionsSepaDebitMandateOptions $mandate_options;

    public SetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;
}
