<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Apps\Install;
use \TypedArray\TypedCollection;

final class GetAppsInstallsResponse200Data extends TypedCollection
{
    protected Install $type;
}
