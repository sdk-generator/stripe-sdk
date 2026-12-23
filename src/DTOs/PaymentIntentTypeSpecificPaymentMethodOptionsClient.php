<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PaymentIntentTypeSpecificPaymentMethodOptionsClientCaptureMethod,
    PaymentIntentTypeSpecificPaymentMethodOptionsClientSetupFutureUsage,
    PaymentIntentTypeSpecificPaymentMethodOptionsClientVerificationMethod
};

final class PaymentIntentTypeSpecificPaymentMethodOptionsClient extends DTO
{
    public PaymentIntentTypeSpecificPaymentMethodOptionsClientCaptureMethod $capture_method;

    public PaymentFlowsInstallmentOptions $installments;

    public PaymentIntentPaymentMethodOptionsMandateOptionsPayto $mandate_options;

    public bool $request_incremental_authorization_support;

    public bool $require_cvc_recollection;

    public PaymentMethodOptionsCardPresentRouting $routing;

    public PaymentIntentTypeSpecificPaymentMethodOptionsClientSetupFutureUsage $setup_future_usage;

    public PaymentIntentTypeSpecificPaymentMethodOptionsClientVerificationMethod $verification_method;
}
