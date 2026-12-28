<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class SetupIntentData extends DTO
{
    #[Length(max: 1000)]
    public string $description;

    public StringMap $metadata;

    public string $on_behalf_of;
}
