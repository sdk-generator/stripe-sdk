<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage7;

final class PostSetupIntentsBodyPaymentMethodOptionsUpi extends DTO
{
    public PostSetupIntentsBodyPaymentMethodOptionsUpiMandateOptions $mandate_options;

    public SetupFutureUsage7 $setup_future_usage;
}
