<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post\Card;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentMethods\ByPaymentMethod\Post\Card\NetworksPreferred;

final class Networks extends DTO
{
    public NetworksPreferred $preferred;
}
