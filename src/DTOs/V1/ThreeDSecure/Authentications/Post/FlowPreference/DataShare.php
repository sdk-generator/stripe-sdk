<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\FlowPreference;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\ThreeDSecure\Authentications\Post\FlowPreference\DataShareType;

final class DataShare extends DTO
{
    #[Required]
    public DataShareType $type;
}
