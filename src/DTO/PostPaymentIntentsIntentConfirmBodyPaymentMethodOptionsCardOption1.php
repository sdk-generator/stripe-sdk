<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CaptureMethod5, Network5, RequestExtendedAuthorization, RequestIncrementalAuthorization, RequestMulticapture,
    RequestOvercapture, RequestThreeDSecure, SetupFutureUsage7
};

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCardOption1 extends DTO
{
    public CaptureMethod5 $capture_method;

    #[Length(max: 5000)]
    public string $cvc_token;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCardOption1Installments $installments;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCardOption1MandateOptions $mandate_options;

    #[Length(max: 5000)]
    public Network5 $network;

    public RequestExtendedAuthorization $request_extended_authorization;

    public RequestIncrementalAuthorization $request_incremental_authorization;

    public RequestMulticapture $request_multicapture;

    public RequestOvercapture $request_overcapture;

    public RequestThreeDSecure $request_three_d_secure;

    public bool $require_cvc_recollection;

    public SetupFutureUsage7 $setup_future_usage;

    public string $statement_descriptor_suffix_kana;

    public string $statement_descriptor_suffix_kanji;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCardOption1ThreeDSecure $three_d_secure;
}
