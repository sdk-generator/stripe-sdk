<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod, RequestExtendedAuthorization, RequestThreeDSecure, SetupFutureUsage4};

final class PostCheckoutSessionsBodyPaymentMethodOptionsCard extends DTO
{
    public CaptureMethod $capture_method;

    public PostCheckoutSessionsBodyPaymentMethodOptionsCardInstallments $installments;

    public RequestExtendedAuthorization $request_extended_authorization;

    public RequestExtendedAuthorization $request_incremental_authorization;

    public RequestExtendedAuthorization $request_multicapture;

    public RequestExtendedAuthorization $request_overcapture;

    public RequestThreeDSecure $request_three_d_secure;

    public PostCheckoutSessionsBodyPaymentMethodOptionsCardRestrictions $restrictions;

    public SetupFutureUsage4 $setup_future_usage;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix_kana;

    #[Length(max: 17)]
    public string $statement_descriptor_suffix_kanji;
}
