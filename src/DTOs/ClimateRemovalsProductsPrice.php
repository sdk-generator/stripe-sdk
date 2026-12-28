<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ClimateRemovalsProductsPrice extends DTO
{
    #[Required]
    public int $amount_fees;

    #[Required]
    public int $amount_subtotal;

    #[Required]
    public int $amount_total;
}
