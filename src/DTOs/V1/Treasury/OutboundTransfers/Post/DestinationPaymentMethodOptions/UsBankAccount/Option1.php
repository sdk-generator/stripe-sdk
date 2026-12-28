<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundTransfers\Post\DestinationPaymentMethodOptions\UsBankAccount;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\OutboundPaymentsPaymentMethodDetailsUsBankAccountNetwork;

final class Option1 extends DTO
{
    public OutboundPaymentsPaymentMethodDetailsUsBankAccountNetwork $network;
}
