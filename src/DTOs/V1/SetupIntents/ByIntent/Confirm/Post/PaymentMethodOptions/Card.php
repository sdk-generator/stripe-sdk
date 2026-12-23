<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\{MandateOptions, ThreeDSecure};
use \StripeSDK\Enums\{Network5, RequestThreeDSecure};

final class Card extends DTO
{
    public MandateOptions $mandate_options;

    #[Length(max: 5000)]
    public Network5 $network;

    public RequestThreeDSecure $request_three_d_secure;

    public ThreeDSecure $three_d_secure;
}
