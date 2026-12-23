<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\Rendering;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Invoices\ByInvoice\Post\Rendering\PdfPageSize;

final class Pdf extends DTO
{
    public PdfPageSize $page_size;
}
