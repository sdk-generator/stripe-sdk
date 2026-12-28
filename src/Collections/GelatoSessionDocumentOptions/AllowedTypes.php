<?php
declare(strict_types=1);

namespace StripeSDK\Collections\GelatoSessionDocumentOptions;

use \StripeSDK\Enums\GelatoReportDocumentOptionsAllowedTypes;
use \TypedArray\TypedCollection;

final class AllowedTypes extends TypedCollection
{
    protected GelatoReportDocumentOptionsAllowedTypes $type;
}
