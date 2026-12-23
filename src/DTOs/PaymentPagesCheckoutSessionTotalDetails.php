<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentPagesCheckoutSessionTotalDetails extends DTO
{
    #[Required]
    public int $amount_discount;

    public ?int $amount_shipping;

    #[Required]
    public int $amount_tax;

    public PaymentPagesCheckoutSessionTotalDetailsResourceBreakdown $breakdown;
}
