<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Invoices\ByInvoice\Lines;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByLineItemId extends UriParams
{
    #[Length(max: 5000)]
    public string $invoice;

    #[Length(max: 5000)]
    public string $line_item_id;
}
