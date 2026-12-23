<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoiceitems\ByInvoiceitem\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Pricing extends DTO
{
    #[Length(max: 5000)]
    public string $price;
}
