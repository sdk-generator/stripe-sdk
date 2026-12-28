<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Invoices\ByInvoice;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class MarkUncollectible extends UriParams
{
    #[Length(max: 5000)]
    public string $invoice;
}
