<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PageSize;

final class InvoiceRenderingPdf extends DTO
{
    public ?PageSize $page_size;
}
