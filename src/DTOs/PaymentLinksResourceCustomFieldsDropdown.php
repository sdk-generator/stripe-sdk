<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentLinksResourceCustomFieldsDropdownOptionArray;

final class PaymentLinksResourceCustomFieldsDropdown extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $default_value;

    #[Required]
    public PaymentLinksResourceCustomFieldsDropdownOptionArray $options;
}
