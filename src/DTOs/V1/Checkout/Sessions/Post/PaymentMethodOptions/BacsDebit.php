<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\BacsDebit\MandateOptions;
use \StripeSDK\Enums\SetupFutureUsage;

final class BacsDebit extends DTO
{
    public MandateOptions $mandate_options;

    public SetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;
}
