<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundTransfers\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Treasury\OutboundTransfers\Post\DestinationPaymentMethodOptions\UsBankAccount\Option1;

final class DestinationPaymentMethodOptions extends DTO
{
    public string|Option1 $us_bank_account;
}
