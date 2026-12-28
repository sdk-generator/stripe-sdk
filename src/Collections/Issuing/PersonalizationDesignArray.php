<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Issuing;

use \StripeSDK\DTOs\Issuing\PersonalizationDesign;
use \TypedArray\TypedCollection;

final class PersonalizationDesignArray extends TypedCollection
{
    protected PersonalizationDesign $type;
}
