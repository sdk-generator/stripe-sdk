<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Post\CashBalance\Settings;

final class CashBalance extends DTO
{
    public Settings $settings;
}
