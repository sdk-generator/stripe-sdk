<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\Flight\Segments\Item;
use \TypedArray\TypedCollection;

final class PostTestHelpersIssuingAuthorizationsAuthorizationCaptureBodyPurchaseDetailsFlightSegments extends TypedCollection
{
    protected Item $type;
}
