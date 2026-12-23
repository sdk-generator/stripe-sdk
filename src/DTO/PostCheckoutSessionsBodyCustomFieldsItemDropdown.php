<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCheckoutSessionsBodyCustomFieldsItemDropdownOptions;

final class PostCheckoutSessionsBodyCustomFieldsItemDropdown extends DTO
{
    #[Length(max: 100)]
    public string $default_value;

    #[Required]
    public PostCheckoutSessionsBodyCustomFieldsItemDropdownOptions $options;
}
