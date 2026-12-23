<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\IssuingDisputeOtherEvidenceProductType;

final class IssuingDisputeOtherEvidence extends DTO
{
    public string|File|null $additional_documentation;

    #[Length(max: 5000), NullableField]
    public ?string $explanation;

    #[Length(max: 5000), NullableField]
    public ?string $product_description;

    public ?IssuingDisputeOtherEvidenceProductType $product_type;
}
