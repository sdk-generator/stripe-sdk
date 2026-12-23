<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomFields\Item;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Label extends DTO
{
    #[Required, Length(max: 100)]
    public string $custom;

    #[Wire('type')]
    public const string TYPE = 'custom';
}
