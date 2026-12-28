<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\QuotesResourceUpfront\LineItems;

final class QuotesResourceUpfront extends DTO
{
    #[Required]
    public int $amount_subtotal;

    #[Required]
    public int $amount_total;

    public LineItems $line_items;

    #[Required]
    public QuotesResourceTotalDetails $total_details;
}
