<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage;

final class PostCheckoutSessionsBodyPaymentMethodOptionsBacsDebit extends DTO
{
    public PostCheckoutSessionsBodyPaymentMethodOptionsBacsDebitMandateOptions $mandate_options;

    public SetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;
}
