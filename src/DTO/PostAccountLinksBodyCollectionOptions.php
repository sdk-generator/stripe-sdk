<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Fields, FutureRequirements};

final class PostAccountLinksBodyCollectionOptions extends DTO
{
    public Fields $fields;

    public FutureRequirements $future_requirements;
}
