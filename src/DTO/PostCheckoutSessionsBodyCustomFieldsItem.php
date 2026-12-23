<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type50;

final class PostCheckoutSessionsBodyCustomFieldsItem extends DTO
{
    public PostCheckoutSessionsBodyCustomFieldsItemDropdown $dropdown;

    #[Required, Length(max: 200)]
    public string $key;

    #[Required]
    public PostCheckoutSessionsBodyCustomFieldsItemLabel $label;

    public PostCheckoutSessionsBodyCustomFieldsItemNumeric $numeric;

    public bool $optional;

    public PostCheckoutSessionsBodyCustomFieldsItemText $text;

    #[Required]
    public Type50 $type;
}
