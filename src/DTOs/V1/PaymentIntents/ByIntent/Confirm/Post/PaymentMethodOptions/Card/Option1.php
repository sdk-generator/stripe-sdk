<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\Option1\{
    Installments, MandateOptions, ThreeDSecure
};
use \StripeSDK\Enums\{
    CheckoutCardPaymentMethodOptionsRequestExtendedAuthorization,
    CheckoutCardPaymentMethodOptionsRequestIncrementalAuthorization,
    CheckoutCardPaymentMethodOptionsRequestMulticapture, CheckoutCardPaymentMethodOptionsRequestOvercapture,
    CheckoutCardPaymentMethodOptionsRequestThreeDSecure, PaymentIntentPaymentMethodOptionsCardNetwork
};
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\{
    Option1CaptureMethod, Option1SetupFutureUsage
};

final class Option1 extends DTO
{
    public Option1CaptureMethod $capture_method;

    #[Length(max: 5000)]
    public string $cvc_token;

    public Installments $installments;

    public MandateOptions $mandate_options;

    #[Length(max: 5000)]
    public PaymentIntentPaymentMethodOptionsCardNetwork $network;

    public CheckoutCardPaymentMethodOptionsRequestExtendedAuthorization $request_extended_authorization;

    public CheckoutCardPaymentMethodOptionsRequestIncrementalAuthorization $request_incremental_authorization;

    public CheckoutCardPaymentMethodOptionsRequestMulticapture $request_multicapture;

    public CheckoutCardPaymentMethodOptionsRequestOvercapture $request_overcapture;

    public CheckoutCardPaymentMethodOptionsRequestThreeDSecure $request_three_d_secure;

    public bool $require_cvc_recollection;

    public Option1SetupFutureUsage $setup_future_usage;

    public string $statement_descriptor_suffix_kana;

    public string $statement_descriptor_suffix_kanji;

    public ThreeDSecure $three_d_secure;
}
