<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class PaymentMethodCustom extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $display_name;

    public ?CustomLogo $logo;

    #[Required, Length(max: 5000)]
    public string $type;
}
