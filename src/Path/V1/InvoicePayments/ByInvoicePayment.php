<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\InvoicePayments;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByInvoicePayment extends UriParams
{
    #[Length(max: 5000)]
    public string $invoice_payment;
}
