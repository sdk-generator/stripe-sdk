<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class AccountBrandingSettings extends DTO
{
    public string|File|null $icon;

    public string|File|null $logo;

    #[Length(max: 5000), NullableField]
    public ?string $primary_color;

    #[Length(max: 5000), NullableField]
    public ?string $secondary_color;
}
