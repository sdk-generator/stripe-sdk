<?php
declare(strict_types=1);

namespace StripeSDK\Collections\GelatoReportDocumentOptions;

use \StripeSDK\Enums\GelatoReportDocumentOptionsAllowedTypes;
use \TypedArray\TypedCollection;

final class AllowedTypes extends TypedCollection
{
    protected GelatoReportDocumentOptionsAllowedTypes $type;
}
