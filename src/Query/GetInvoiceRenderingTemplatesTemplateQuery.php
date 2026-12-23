<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class GetInvoiceRenderingTemplatesTemplateQuery extends QueryParams
{
    public StringMap $expand;

    public int $version;
}
