<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QuotesResourceUpfront extends DTO
{
    #[Required]
    public int $amount_subtotal;

    #[Required]
    public int $amount_total;

    public QuotesResourceUpfrontLineItems $line_items;

    #[Required]
    public QuotesResourceTotalDetails $total_details;
}
