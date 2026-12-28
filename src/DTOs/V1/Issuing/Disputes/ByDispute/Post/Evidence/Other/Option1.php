<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\Other;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Issuing\Disputes\ByDispute\Post\Evidence\Canceled\Option1ProductType;

final class Option1 extends DTO
{
    public string $additional_documentation;

    public string $explanation;

    public string $product_description;

    public Option1ProductType $product_type;
}
