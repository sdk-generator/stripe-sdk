<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\AccountLinks\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Fields, FutureRequirements};

final class CollectionOptions extends DTO
{
    public Fields $fields;

    public FutureRequirements $future_requirements;
}
