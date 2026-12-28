<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\Flight;

use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\Flight\Segments\Item;
use \TypedArray\TypedCollection;

final class Segments extends TypedCollection
{
    protected Item $type;
}
