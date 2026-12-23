<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class LegalEntityCompanyVerificationDocument extends DTO
{
    public string|File|null $back;

    #[Length(max: 5000), NullableField]
    public ?string $details;

    #[Length(max: 5000), NullableField]
    public ?string $details_code;

    public string|File|null $front;
}
