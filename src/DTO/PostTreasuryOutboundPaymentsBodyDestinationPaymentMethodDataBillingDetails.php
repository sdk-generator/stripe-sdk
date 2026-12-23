<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTreasuryOutboundPaymentsBodyDestinationPaymentMethodDataBillingDetails extends DTO
{
    public string|PostTreasuryOutboundPaymentsBodyDestinationPaymentMethodDataBillingDetailsAddressOption1 $address;

    public string $email;

    public string $name;

    public string $phone;
}
