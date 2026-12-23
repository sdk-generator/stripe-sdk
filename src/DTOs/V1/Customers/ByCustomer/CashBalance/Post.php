<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\CashBalance;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\CashBalance\Post\Settings;

final class Post extends DTO
{
    public StringMap $expand;

    public Settings $settings;
}
