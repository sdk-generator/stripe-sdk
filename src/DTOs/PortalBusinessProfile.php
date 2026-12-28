<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PortalBusinessProfile extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $headline;

    #[Length(max: 5000), NullableField]
    public ?string $privacy_policy_url;

    #[Length(max: 5000), NullableField]
    public ?string $terms_of_service_url;
}
