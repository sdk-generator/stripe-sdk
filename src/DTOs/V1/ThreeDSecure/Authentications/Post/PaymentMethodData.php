<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post;

use \stdClass;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\PaymentMethodData\BillingDetails;

final class PaymentMethodData extends DTO
{
    public BillingDetails $billing_details;

    #[Required]
    public stdClass $card;

    #[Wire('type')]
    public const string TYPE = 'card';
}
