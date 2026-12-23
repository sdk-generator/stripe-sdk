<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Settings\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Tax\Settings\Post\DefaultsTaxBehavior;

final class Defaults extends DTO
{
    public DefaultsTaxBehavior $tax_behavior;

    public string $tax_code;
}
