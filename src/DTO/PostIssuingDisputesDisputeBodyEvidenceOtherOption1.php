<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ProductType2;

final class PostIssuingDisputesDisputeBodyEvidenceOtherOption1 extends DTO
{
    public string $additional_documentation;

    public string $explanation;

    public string $product_description;

    public ProductType2 $product_type;
}
