<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Identity\VerificationReport;
use \TypedArray\TypedCollection;

final class GetIdentityVerificationReportsResponse200Data extends TypedCollection
{
    protected VerificationReport $type;
}
