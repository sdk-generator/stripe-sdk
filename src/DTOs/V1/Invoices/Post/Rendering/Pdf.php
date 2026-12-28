<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\Post\Rendering;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoiceRenderingPdfPageSize;

final class Pdf extends DTO
{
    public InvoiceRenderingPdfPageSize $page_size;
}
