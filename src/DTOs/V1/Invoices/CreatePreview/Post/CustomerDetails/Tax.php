<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\CustomerDetails;

use \SDKRuntime\Models\DTO;

final class Tax extends DTO
{
    public string $ip_address;
}
