<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Apps;

use \StripeSDK\DTOs\Apps\Install;
use \TypedArray\TypedCollection;

final class InstallArray extends TypedCollection
{
    protected Install $type;
}
