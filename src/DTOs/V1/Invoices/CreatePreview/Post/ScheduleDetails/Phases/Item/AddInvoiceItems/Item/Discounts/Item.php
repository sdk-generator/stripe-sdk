<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item\AddInvoiceItems\Item\Discounts;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Length(max: 5000)]
    public string $coupon;

    #[Length(max: 5000)]
    public string $discount;

    #[Length(max: 5000)]
    public string $promotion_code;
}
