<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodData;

/**
 * billing_details_inner_params
 */
final class BillingDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodData\BillingDetails\DetailsAddressDTO $address;
    public \StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodData\BillingDetails\DetailsEmailDTO $email;
    public \StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodData\BillingDetails\DetailsNameDTO $name;
    public \StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodData\BillingDetails\DetailsPhoneDTO $phone;
}
