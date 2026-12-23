<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostPaymentLinksPaymentLinkBodyCustomFieldsItemDropdownOptionsItem extends DTO
{
    #[Required, Length(max: 100)]
    public string $label;

    #[Required, Length(max: 100)]
    public string $value;
}
