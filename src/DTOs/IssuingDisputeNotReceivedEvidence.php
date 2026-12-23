<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\IssuingDisputeNotReceivedEvidenceProductType;

final class IssuingDisputeNotReceivedEvidence extends DTO
{
    public string|File|null $additional_documentation;

    public ?int $expected_at;

    #[Length(max: 5000), NullableField]
    public ?string $explanation;

    #[Length(max: 5000), NullableField]
    public ?string $product_description;

    public ?IssuingDisputeNotReceivedEvidenceProductType $product_type;
}
