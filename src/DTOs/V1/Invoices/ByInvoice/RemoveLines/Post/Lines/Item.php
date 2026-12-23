<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\RemoveLines\Post\Lines;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Behavior2;

final class Item extends DTO
{
    #[Required]
    public Behavior2 $behavior;

    #[Required, Length(max: 5000)]
    public string $id;
}
