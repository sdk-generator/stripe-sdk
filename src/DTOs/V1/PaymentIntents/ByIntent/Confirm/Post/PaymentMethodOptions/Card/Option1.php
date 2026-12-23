<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\Option1\{
    Installments, MandateOptions, ThreeDSecure
};
use \StripeSDK\Enums\{
    CaptureMethod5, Network5, RequestExtendedAuthorization, RequestIncrementalAuthorization, RequestMulticapture,
    RequestOvercapture, RequestThreeDSecure, SetupFutureUsage7
};

final class Option1 extends DTO
{
    public CaptureMethod5 $capture_method;

    #[Length(max: 5000)]
    public string $cvc_token;

    public Installments $installments;

    public MandateOptions $mandate_options;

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

    public ThreeDSecure $three_d_secure;
}
