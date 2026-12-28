<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post\FrMealVoucherConecs\DisplayPreference;

final class FrMealVoucherConecs extends DTO
{
    public DisplayPreference $display_preference;
}
