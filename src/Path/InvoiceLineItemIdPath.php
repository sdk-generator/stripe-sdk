<?php
declare(strict_types=1);

namespace StripeSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class InvoiceLineItemIdPath extends UriParams
{
    #[Required, Length(max: 5000)]
    public string $invoice;

    #[Required, Length(max: 5000)]
    public string $line_item_id;
}
