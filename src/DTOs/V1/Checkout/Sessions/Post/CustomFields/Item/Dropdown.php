<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\CustomFields\Item;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCheckoutSessionsBodyCustomFieldsItemDropdownOptions;

final class Dropdown extends DTO
{
    #[Length(max: 100)]
    public string $default_value;

    #[Required]
    public PostCheckoutSessionsBodyCustomFieldsItemDropdownOptions $options;
}
