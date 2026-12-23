<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\NotReceived;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Issuing\Disputes\ByDispute\Post\Evidence\NotReceived\Option1ProductType;

final class Option1 extends DTO
{
    public string $additional_documentation;

    public int|string $expected_at;

    public string $explanation;

    public string $product_description;

    public Option1ProductType $product_type;
}
