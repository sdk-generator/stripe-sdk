<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\RemoveLines\Post\Lines;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Invoices\ByInvoice\RemoveLines\Post\Lines\ItemBehavior;

final class Item extends DTO
{
    #[Required]
    public ItemBehavior $behavior;

    #[Required, Length(max: 5000)]
    public string $id;
}
