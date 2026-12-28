<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\AccountLinks\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\AccountLinks\Post\{CollectionOptionsFields, CollectionOptionsFutureRequirements};

final class CollectionOptions extends DTO
{
    public CollectionOptionsFields $fields;

    public CollectionOptionsFutureRequirements $future_requirements;
}
