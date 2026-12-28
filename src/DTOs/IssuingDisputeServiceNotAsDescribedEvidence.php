<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class IssuingDisputeServiceNotAsDescribedEvidence extends DTO
{
    public string|File|null $additional_documentation;

    public ?int $canceled_at;

    #[Length(max: 5000), NullableField]
    public ?string $cancellation_reason;

    #[Length(max: 5000), NullableField]
    public ?string $explanation;

    public ?int $received_at;
}
