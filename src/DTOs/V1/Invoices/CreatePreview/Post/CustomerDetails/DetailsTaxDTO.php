<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\CustomerDetails;

/**
 * tax_param
 */
final class DetailsTaxDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\CustomerDetails\Tax\IpAddressDTO $ip_address;
}
