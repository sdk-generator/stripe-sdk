<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundTransfers\Post\DestinationPaymentMethodOptions\UsBankAccount;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Network4;

final class Option1 extends DTO
{
    public Network4 $network;
}
