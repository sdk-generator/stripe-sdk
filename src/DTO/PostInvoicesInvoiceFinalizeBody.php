<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostInvoicesInvoiceFinalizeBody extends DTO
{
    public bool $auto_advance;

    public StringMap $expand;
}
