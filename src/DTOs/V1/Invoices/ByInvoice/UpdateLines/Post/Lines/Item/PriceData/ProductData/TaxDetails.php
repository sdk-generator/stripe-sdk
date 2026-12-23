<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\Lines\Item\PriceData\ProductData;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class TaxDetails extends DTO
{
    #[Length(max: 5000)]
    public string $performance_location;

    public string $tax_code;
}
