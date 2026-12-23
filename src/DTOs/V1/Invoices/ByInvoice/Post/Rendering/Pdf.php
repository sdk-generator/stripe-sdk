<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\Rendering;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PageSize;

final class Pdf extends DTO
{
    public PageSize $page_size;
}
