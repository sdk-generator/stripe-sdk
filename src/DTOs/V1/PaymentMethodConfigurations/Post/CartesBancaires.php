<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentMethodConfigurations\Post\CartesBancaires\DisplayPreference;

final class CartesBancaires extends DTO
{
    public DisplayPreference $display_preference;
}
