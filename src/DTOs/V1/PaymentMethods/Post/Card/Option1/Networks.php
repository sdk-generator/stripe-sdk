<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\Post\Card\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentMethods\Post\Card\Option1\NetworksPreferred;

final class Networks extends DTO
{
    public NetworksPreferred $preferred;
}
