<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\SetupIntent;
use \TypedArray\TypedCollection;

final class GetSetupIntentsResponse200Data extends TypedCollection
{
    protected SetupIntent $type;
}
