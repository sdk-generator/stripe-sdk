<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class PostThreeDSecureAuthenticationsBodyPaymentMethodData extends DTO
{
    public PostThreeDSecureAuthenticationsBodyPaymentMethodDataBillingDetails $billing_details;

    #[Required]
    public stdClass $card;

    #[Wire('type')]
    public const string TYPE = 'card';
}
