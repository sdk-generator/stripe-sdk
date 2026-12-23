<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class LegalEntityPersonVerification extends DTO
{
    public ?LegalEntityPersonVerificationDocument $additional_document;

    #[Length(max: 5000), NullableField]
    public ?string $details;

    #[Length(max: 5000), NullableField]
    public ?string $details_code;

    public LegalEntityPersonVerificationDocument $document;

    #[Required, Length(max: 5000)]
    public string $status;
}
