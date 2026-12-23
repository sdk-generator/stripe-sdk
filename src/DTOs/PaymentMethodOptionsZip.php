<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsZipSetupFutureUsage;

final class PaymentMethodOptionsZip extends DTO
{
    public PaymentMethodOptionsZipSetupFutureUsage $setup_future_usage;
}
