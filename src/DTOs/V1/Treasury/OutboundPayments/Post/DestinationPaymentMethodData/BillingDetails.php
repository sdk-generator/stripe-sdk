<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodData;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodData\BillingDetails\Address\Option1;

final class BillingDetails extends DTO
{
    public string|Option1 $address;

    public string $email;

    public string $name;

    public string $phone;
}
