<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Settings\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxBehavior3;

final class Defaults extends DTO
{
    public TaxBehavior3 $tax_behavior;

    public string $tax_code;
}
