<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\InvoiceRenderingTemplate;
use \TypedArray\TypedCollection;

final class GetInvoiceRenderingTemplatesResponse200Data extends TypedCollection
{
    protected InvoiceRenderingTemplate $type;
}
