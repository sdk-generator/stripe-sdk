<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundTransfers\Post\DestinationPaymentMethodOptions\UsBankAccount;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Treasury\OutboundTransfers\Post\DestinationPaymentMethodOptions\UsBankAccount\Option1Network;

final class Option1 extends DTO
{
    public Option1Network $network;
}
