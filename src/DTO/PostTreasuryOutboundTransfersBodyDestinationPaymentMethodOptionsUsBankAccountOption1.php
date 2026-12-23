<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Network4;

final class PostTreasuryOutboundTransfersBodyDestinationPaymentMethodOptionsUsBankAccountOption1 extends DTO
{
    public Network4 $network;
}
