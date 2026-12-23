<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type50;

final class PaymentPagesCheckoutSessionCustomFields extends DTO
{
    public PaymentPagesCheckoutSessionCustomFieldsDropdown $dropdown;

    #[Required, Length(max: 5000)]
    public string $key;

    #[Required]
    public PaymentPagesCheckoutSessionCustomFieldsLabel $label;

    public PaymentPagesCheckoutSessionCustomFieldsNumeric $numeric;

    #[Required]
    public bool $optional;

    public PaymentPagesCheckoutSessionCustomFieldsText $text;

    #[Required]
    public Type50 $type;
}
