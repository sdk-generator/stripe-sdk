<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Identity\VerificationSessions\BySession\Post\Options\Document\Option1;

use \StripeSDK\Enums\GelatoReportDocumentOptionsAllowedTypes;
use \TypedArray\TypedCollection;

final class AllowedTypes extends TypedCollection
{
    protected GelatoReportDocumentOptionsAllowedTypes $type;
}
