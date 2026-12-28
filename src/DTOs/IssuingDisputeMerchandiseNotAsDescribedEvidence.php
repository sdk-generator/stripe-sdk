<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\IssuingDisputeCanceledEvidenceReturnStatus;

final class IssuingDisputeMerchandiseNotAsDescribedEvidence extends DTO
{
    public string|File|null $additional_documentation;

    #[Length(max: 5000), NullableField]
    public ?string $explanation;

    public ?int $received_at;

    #[Length(max: 5000), NullableField]
    public ?string $return_description;

    public ?IssuingDisputeCanceledEvidenceReturnStatus $return_status;

    public ?int $returned_at;
}
