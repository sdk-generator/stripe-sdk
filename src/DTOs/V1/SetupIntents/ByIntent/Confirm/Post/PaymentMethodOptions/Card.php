<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\{MandateOptions, ThreeDSecure};
use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\{CardNetwork, CardRequestThreeDSecure};

final class Card extends DTO
{
    public MandateOptions $mandate_options;

    #[Length(max: 5000)]
    public CardNetwork $network;

    public CardRequestThreeDSecure $request_three_d_secure;

    public ThreeDSecure $three_d_secure;
}
