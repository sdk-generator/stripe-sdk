<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PageSize;

final class PostInvoicesInvoiceBodyRenderingPdf extends DTO
{
    public PageSize $page_size;
}
