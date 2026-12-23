<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\AppsInstall;
use \TypedArray\TypedCollection;

final class GetAppsInstallsResponse200Data extends TypedCollection
{
    protected AppsInstall $type;
}
