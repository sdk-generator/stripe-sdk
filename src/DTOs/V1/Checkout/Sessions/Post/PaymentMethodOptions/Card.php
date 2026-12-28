<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\Card\{Installments, Restrictions};
use \StripeSDK\Enums\{
    CheckoutAffirmPaymentMethodOptionsCaptureMethod, CheckoutCardPaymentMethodOptionsRequestExtendedAuthorization,
    CheckoutCardPaymentMethodOptionsRequestIncrementalAuthorization,
    CheckoutCardPaymentMethodOptionsRequestMulticapture, CheckoutCardPaymentMethodOptionsRequestOvercapture,
    CheckoutCardPaymentMethodOptionsRequestThreeDSecure, ConfirmationTokenSetupFutureUsage
};

final class Card extends DTO
{
    public CheckoutAffirmPaymentMethodOptionsCaptureMethod $capture_method;

    public Installments $installments;

    public CheckoutCardPaymentMethodOptionsRequestExtendedAuthorization $request_extended_authorization;

    public CheckoutCardPaymentMethodOptionsRequestIncrementalAuthorization $request_incremental_authorization;

    public CheckoutCardPaymentMethodOptionsRequestMulticapture $request_multicapture;

    public CheckoutCardPaymentMethodOptionsRequestOvercapture $request_overcapture;

    public CheckoutCardPaymentMethodOptionsRequestThreeDSecure $request_three_d_secure;

    public Restrictions $restrictions;

    public ConfirmationTokenSetupFutureUsage $setup_future_usage;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix_kana;

    #[Length(max: 17)]
    public string $statement_descriptor_suffix_kanji;
}
