<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\Option1\{
    Installments, MandateOptions, ThreeDSecure
};
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\{
    Option1CaptureMethod, Option1Network, Option1RequestExtendedAuthorization, Option1RequestIncrementalAuthorization,
    Option1RequestMulticapture, Option1RequestOvercapture, Option1RequestThreeDSecure, Option1SetupFutureUsage
};

final class Option1 extends DTO
{
    public Option1CaptureMethod $capture_method;

    #[Length(max: 5000)]
    public string $cvc_token;

    public Installments $installments;

    public MandateOptions $mandate_options;

    #[Length(max: 5000)]
    public Option1Network $network;

    public Option1RequestExtendedAuthorization $request_extended_authorization;

    public Option1RequestIncrementalAuthorization $request_incremental_authorization;

    public Option1RequestMulticapture $request_multicapture;

    public Option1RequestOvercapture $request_overcapture;

    public Option1RequestThreeDSecure $request_three_d_secure;

    public bool $require_cvc_recollection;

    public Option1SetupFutureUsage $setup_future_usage;

    public string $statement_descriptor_suffix_kana;

    public string $statement_descriptor_suffix_kanji;

    public ThreeDSecure $three_d_secure;
}
