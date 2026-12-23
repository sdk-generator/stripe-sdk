<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Collect, FutureRequirements};

final class PostAccountLinksBodyCollectionOptions extends DTO
{
    public Collect $fields;

    public FutureRequirements $future_requirements;
}
