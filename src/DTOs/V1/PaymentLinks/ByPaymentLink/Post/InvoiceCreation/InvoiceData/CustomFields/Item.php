<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\InvoiceCreation\InvoiceData\CustomFields;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required, Length(max: 40)]
    public string $name;

    #[Required, Length(max: 140)]
    public string $value;
}
