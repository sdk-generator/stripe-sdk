<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\Card\{Installments, Restrictions};
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{
    CardCaptureMethod, CardRequestExtendedAuthorization, CardRequestIncrementalAuthorization, CardRequestMulticapture,
    CardRequestOvercapture, CardRequestThreeDSecure, CardSetupFutureUsage
};

final class Card extends DTO
{
    public CardCaptureMethod $capture_method;

    public Installments $installments;

    public CardRequestExtendedAuthorization $request_extended_authorization;

    public CardRequestIncrementalAuthorization $request_incremental_authorization;

    public CardRequestMulticapture $request_multicapture;

    public CardRequestOvercapture $request_overcapture;

    public CardRequestThreeDSecure $request_three_d_secure;

    public Restrictions $restrictions;

    public CardSetupFutureUsage $setup_future_usage;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix_kana;

    #[Length(max: 17)]
    public string $statement_descriptor_suffix_kanji;
}
