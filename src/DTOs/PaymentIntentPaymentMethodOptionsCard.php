<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PaymentIntentPaymentMethodOptionsCardCaptureMethod, PaymentIntentPaymentMethodOptionsCardNetwork,
    PaymentIntentPaymentMethodOptionsCardRequestExtendedAuthorization,
    PaymentIntentPaymentMethodOptionsCardRequestIncrementalAuthorization,
    PaymentIntentPaymentMethodOptionsCardRequestMulticapture, PaymentIntentPaymentMethodOptionsCardRequestOvercapture,
    PaymentIntentPaymentMethodOptionsCardRequestThreeDSecure, PaymentIntentPaymentMethodOptionsCardSetupFutureUsage
};

final class PaymentIntentPaymentMethodOptionsCard extends DTO
{
    public PaymentIntentPaymentMethodOptionsCardCaptureMethod $capture_method;

    public ?PaymentMethodOptionsCardInstallments $installments;

    public ?PaymentMethodOptionsCardMandateOptions $mandate_options;

    public ?PaymentIntentPaymentMethodOptionsCardNetwork $network;

    public PaymentIntentPaymentMethodOptionsCardRequestExtendedAuthorization $request_extended_authorization;

    public PaymentIntentPaymentMethodOptionsCardRequestIncrementalAuthorization $request_incremental_authorization;

    public PaymentIntentPaymentMethodOptionsCardRequestMulticapture $request_multicapture;

    public PaymentIntentPaymentMethodOptionsCardRequestOvercapture $request_overcapture;

    public ?PaymentIntentPaymentMethodOptionsCardRequestThreeDSecure $request_three_d_secure;

    public bool $require_cvc_recollection;

    public PaymentIntentPaymentMethodOptionsCardSetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $statement_descriptor_suffix_kana;

    #[Length(max: 5000)]
    public string $statement_descriptor_suffix_kanji;
}
