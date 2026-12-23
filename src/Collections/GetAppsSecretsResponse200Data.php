<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Apps\Secret;
use \TypedArray\TypedCollection;

final class GetAppsSecretsResponse200Data extends TypedCollection
{
    protected Secret $type;
}
