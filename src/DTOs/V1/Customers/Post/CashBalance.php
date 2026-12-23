<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Customers\Post\CashBalance\Settings;

final class CashBalance extends DTO
{
    public Settings $settings;
}
