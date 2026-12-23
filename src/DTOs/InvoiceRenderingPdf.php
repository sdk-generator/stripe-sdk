<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoiceRenderingPdfPageSize;

final class InvoiceRenderingPdf extends DTO
{
    public ?InvoiceRenderingPdfPageSize $page_size;
}
