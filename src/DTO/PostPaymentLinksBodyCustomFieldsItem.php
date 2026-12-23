<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type52;

final class PostPaymentLinksBodyCustomFieldsItem extends DTO
{
    public PostPaymentLinksBodyCustomFieldsItemDropdown $dropdown;

    #[Required, Length(max: 200)]
    public string $key;

    #[Required]
    public PostPaymentLinksBodyCustomFieldsItemLabel $label;

    public PostPaymentLinksBodyCustomFieldsItemNumeric $numeric;

    public bool $optional;

    public PostPaymentLinksBodyCustomFieldsItemText $text;

    #[Required]
    public Type52 $type;
}
