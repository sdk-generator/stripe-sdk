<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\SetupAttempt;
use \TypedArray\TypedCollection;

final class GetSetupAttemptsResponse200Data extends TypedCollection
{
    protected SetupAttempt $type;
}
