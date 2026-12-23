<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\Card\{Installments, Restrictions};
use \StripeSDK\Enums\{
    CaptureMethod, RequestExtendedAuthorization, RequestIncrementalAuthorization, RequestMulticapture,
    RequestOvercapture, RequestThreeDSecure, SetupFutureUsage4
};

final class Card extends DTO
{
    public CaptureMethod $capture_method;

    public Installments $installments;

    public RequestExtendedAuthorization $request_extended_authorization;

    public RequestIncrementalAuthorization $request_incremental_authorization;

    public RequestMulticapture $request_multicapture;

    public RequestOvercapture $request_overcapture;

    public RequestThreeDSecure $request_three_d_secure;

    public Restrictions $restrictions;

    public SetupFutureUsage4 $setup_future_usage;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix_kana;

    #[Length(max: 17)]
    public string $statement_descriptor_suffix_kanji;
}
