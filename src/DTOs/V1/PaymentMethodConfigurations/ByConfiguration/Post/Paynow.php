<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post\Paynow\DisplayPreference;

final class Paynow extends DTO
{
    public DisplayPreference $display_preference;
}
