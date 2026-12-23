<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\IdentityVerificationReport;
use \TypedArray\TypedCollection;

final class GetIdentityVerificationReportsResponse200Data extends TypedCollection
{
    protected IdentityVerificationReport $type;
}
