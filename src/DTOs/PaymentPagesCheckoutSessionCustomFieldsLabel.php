<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Wire};
use \SDKRuntime\Models\DTO;

final class PaymentPagesCheckoutSessionCustomFieldsLabel extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $custom;

    #[Wire('type')]
    public const string TYPE = 'custom';
}
