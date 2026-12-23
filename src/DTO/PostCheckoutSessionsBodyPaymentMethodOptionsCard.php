<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CaptureMethod, RequestExtendedAuthorization, RequestIncrementalAuthorization, RequestMulticapture,
    RequestOvercapture, RequestThreeDSecure, SetupFutureUsage4
};

final class PostCheckoutSessionsBodyPaymentMethodOptionsCard extends DTO
{
    public CaptureMethod $capture_method;

    public PostCheckoutSessionsBodyPaymentMethodOptionsCardInstallments $installments;

    public RequestExtendedAuthorization $request_extended_authorization;

    public RequestIncrementalAuthorization $request_incremental_authorization;

    public RequestMulticapture $request_multicapture;

    public RequestOvercapture $request_overcapture;

    public RequestThreeDSecure $request_three_d_secure;

    public PostCheckoutSessionsBodyPaymentMethodOptionsCardRestrictions $restrictions;

    public SetupFutureUsage4 $setup_future_usage;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix_kana;

    #[Length(max: 17)]
    public string $statement_descriptor_suffix_kanji;
}
