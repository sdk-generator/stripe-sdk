<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type50;

final class PaymentLinksResourceCustomFields extends DTO
{
    public PaymentLinksResourceCustomFieldsDropdown $dropdown;

    #[Required, Length(max: 5000)]
    public string $key;

    #[Required]
    public PaymentLinksResourceCustomFieldsLabel $label;

    public PaymentLinksResourceCustomFieldsNumeric $numeric;

    #[Required]
    public bool $optional;

    public PaymentLinksResourceCustomFieldsText $text;

    #[Required]
    public Type50 $type;
}
