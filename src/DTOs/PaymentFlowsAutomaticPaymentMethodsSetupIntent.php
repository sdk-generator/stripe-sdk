<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentFlowsAutomaticPaymentMethodsSetupIntentAllowRedirects;

final class PaymentFlowsAutomaticPaymentMethodsSetupIntent extends DTO
{
    public PaymentFlowsAutomaticPaymentMethodsSetupIntentAllowRedirects $allow_redirects;

    public ?bool $enabled;
}
