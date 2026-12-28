<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class IssuingDisputeNoValidAuthorizationEvidence extends DTO
{
    public string|File|null $additional_documentation;

    #[Length(max: 5000), NullableField]
    public ?string $explanation;
}
