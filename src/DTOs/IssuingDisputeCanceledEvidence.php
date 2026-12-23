<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{ProductType, ReturnStatus};

final class IssuingDisputeCanceledEvidence extends DTO
{
    public string|File|null $additional_documentation;

    public ?int $canceled_at;

    public ?bool $cancellation_policy_provided;

    #[Length(max: 5000), NullableField]
    public ?string $cancellation_reason;

    public ?int $expected_at;

    #[Length(max: 5000), NullableField]
    public ?string $explanation;

    #[Length(max: 5000), NullableField]
    public ?string $product_description;

    public ?ProductType $product_type;

    public ?ReturnStatus $return_status;

    public ?int $returned_at;
}
