<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\AppsSecret;
use \TypedArray\TypedCollection;

final class GetAppsSecretsResponse200Data extends TypedCollection
{
    protected AppsSecret $type;
}
