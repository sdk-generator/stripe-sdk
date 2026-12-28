<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentFlowsAutomaticPaymentMethodsPaymentIntentAllowRedirects;

final class PaymentFlowsAutomaticPaymentMethodsSetupIntent extends DTO
{
    public PaymentFlowsAutomaticPaymentMethodsPaymentIntentAllowRedirects $allow_redirects;

    public ?bool $enabled;
}
