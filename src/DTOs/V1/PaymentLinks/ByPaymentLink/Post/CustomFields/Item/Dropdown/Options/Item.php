<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomFields\Item\Dropdown\Options;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required, Length(max: 100)]
    public string $label;

    #[Required, Length(max: 100)]
    public string $value;
}
