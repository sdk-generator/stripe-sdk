<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ProductType2;

final class PostIssuingDisputesDisputeBodyEvidenceNotReceivedOption1 extends DTO
{
    public string $additional_documentation;

    public int|string $expected_at;

    public string $explanation;

    public string $product_description;

    public ProductType2 $product_type;
}
