<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\InvoiceRenderingTemplates;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByTemplate extends UriParams
{
    #[Length(max: 5000)]
    public string $template;
}
