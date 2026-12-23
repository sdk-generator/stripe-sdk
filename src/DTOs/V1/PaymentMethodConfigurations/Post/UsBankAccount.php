<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentMethodConfigurations\Post\UsBankAccount\DisplayPreference;

final class UsBankAccount extends DTO
{
    public DisplayPreference $display_preference;
}
