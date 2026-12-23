<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostAccountsAccountBodySettingsBranding extends DTO
{
    #[Length(max: 5000)]
    public string $icon;

    #[Length(max: 5000)]
    public string $logo;

    #[Length(max: 5000)]
    public string $primary_color;

    #[Length(max: 5000)]
    public string $secondary_color;
}
