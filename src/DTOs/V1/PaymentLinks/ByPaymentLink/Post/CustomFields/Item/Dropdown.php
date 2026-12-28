<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomFields\Item;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\PaymentLinks\ByPaymentLink\Post\CustomFields\Item\Dropdown\Options;

final class Dropdown extends DTO
{
    #[Length(max: 100)]
    public string $default_value;

    #[Required]
    public Options $options;
}
