<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\Canceled;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{ProductType2, ReturnStatus2};

final class Option1 extends DTO
{
    public string $additional_documentation;

    public int|string $canceled_at;

    public bool|string $cancellation_policy_provided;

    public string $cancellation_reason;

    public int|string $expected_at;

    public string $explanation;

    public string $product_description;

    public ProductType2 $product_type;

    public ReturnStatus2 $return_status;

    public int|string $returned_at;
}
