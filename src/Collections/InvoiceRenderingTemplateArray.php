<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\InvoiceRenderingTemplate;
use \TypedArray\TypedCollection;

final class InvoiceRenderingTemplateArray extends TypedCollection
{
    protected InvoiceRenderingTemplate $type;
}
