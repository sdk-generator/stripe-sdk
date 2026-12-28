<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\InvoiceRenderingTemplates\ByTemplate;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Unarchive extends UriParams
{
    #[Length(max: 5000)]
    public string $template;
}
