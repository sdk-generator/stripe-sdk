<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostInvoicesInvoiceMarkUncollectibleBody extends DTO
{
    public StringMap $expand;
}
