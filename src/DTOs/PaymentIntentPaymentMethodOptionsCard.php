<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage, CheckoutAffirmPaymentMethodOptionsCaptureMethod,
    CheckoutCardPaymentMethodOptionsRequestExtendedAuthorization,
    CheckoutCardPaymentMethodOptionsRequestIncrementalAuthorization,
    CheckoutCardPaymentMethodOptionsRequestMulticapture, CheckoutCardPaymentMethodOptionsRequestOvercapture,
    CheckoutCardPaymentMethodOptionsRequestThreeDSecure, PaymentIntentPaymentMethodOptionsCardNetwork
};

final class PaymentIntentPaymentMethodOptionsCard extends DTO
{
    public CheckoutAffirmPaymentMethodOptionsCaptureMethod $capture_method;

    public ?PaymentMethodOptionsCardInstallments $installments;

    public ?PaymentMethodOptionsCardMandateOptions $mandate_options;

    public ?PaymentIntentPaymentMethodOptionsCardNetwork $network;

    public CheckoutCardPaymentMethodOptionsRequestExtendedAuthorization $request_extended_authorization;

    public CheckoutCardPaymentMethodOptionsRequestIncrementalAuthorization $request_incremental_authorization;

    public CheckoutCardPaymentMethodOptionsRequestMulticapture $request_multicapture;

    public CheckoutCardPaymentMethodOptionsRequestOvercapture $request_overcapture;

    public ?CheckoutCardPaymentMethodOptionsRequestThreeDSecure $request_three_d_secure;

    public bool $require_cvc_recollection;

    public CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $statement_descriptor_suffix_kana;

    #[Length(max: 5000)]
    public string $statement_descriptor_suffix_kanji;
}
