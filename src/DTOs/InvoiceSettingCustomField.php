<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InvoiceSettingCustomField extends DTO
{
    #[Required, Length(max: 5000)]
    public string $name;

    #[Required, Length(max: 5000)]
    public string $value;
}
