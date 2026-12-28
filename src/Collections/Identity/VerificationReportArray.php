<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Identity;

use \StripeSDK\DTOs\Identity\VerificationReport;
use \TypedArray\TypedCollection;

final class VerificationReportArray extends TypedCollection
{
    protected VerificationReport $type;
}
