<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AllowRedirects;

final class PaymentFlowsAutomaticPaymentMethodsSetupIntent extends DTO
{
    public AllowRedirects $allow_redirects;

    public ?bool $enabled;
}
