<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomFields;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomFields\Item\{Dropdown, Label, Numeric, Text};
use \StripeSDK\Enums\PaymentLinksResourceCustomFieldsType;

final class Item extends DTO
{
    public Dropdown $dropdown;

    #[Required, Length(max: 200)]
    public string $key;

    #[Required]
    public Label $label;

    public Numeric $numeric;

    public bool $optional;

    public Text $text;

    #[Required]
    public PaymentLinksResourceCustomFieldsType $type;
}
