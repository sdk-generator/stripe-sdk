<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\CustomerDetails\TaxIds;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type102;

final class Item extends DTO
{
    #[Required, Length(max: 5000)]
    public Type102 $type;

    #[Required]
    public string $value;
}
