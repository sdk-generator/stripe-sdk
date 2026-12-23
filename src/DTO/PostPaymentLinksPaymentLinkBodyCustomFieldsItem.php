<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type50;

final class PostPaymentLinksPaymentLinkBodyCustomFieldsItem extends DTO
{
    public PostPaymentLinksPaymentLinkBodyCustomFieldsItemDropdown $dropdown;

    #[Required, Length(max: 200)]
    public string $key;

    #[Required]
    public PostPaymentLinksPaymentLinkBodyCustomFieldsItemLabel $label;

    public PostPaymentLinksPaymentLinkBodyCustomFieldsItemNumeric $numeric;

    public bool $optional;

    public PostPaymentLinksPaymentLinkBodyCustomFieldsItemText $text;

    #[Required]
    public Type50 $type;
}
