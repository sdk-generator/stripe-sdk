<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\MandateData\Option2;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\MandateData\Option2\CustomerAcceptance\Online;

final class CustomerAcceptance extends DTO
{
    #[Required]
    public Online $online;

    #[Wire('type')]
    public const string TYPE = 'online';
}
