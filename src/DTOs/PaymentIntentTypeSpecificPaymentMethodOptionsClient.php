<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod3, SetupFutureUsage, VerificationMethod};

final class PaymentIntentTypeSpecificPaymentMethodOptionsClient extends DTO
{
    public CaptureMethod3 $capture_method;

    public PaymentFlowsInstallmentOptions $installments;

    public PaymentIntentPaymentMethodOptionsMandateOptionsPayto $mandate_options;

    public bool $request_incremental_authorization_support;

    public bool $require_cvc_recollection;

    public PaymentMethodOptionsCardPresentRouting $routing;

    public SetupFutureUsage $setup_future_usage;

    public VerificationMethod $verification_method;
}
