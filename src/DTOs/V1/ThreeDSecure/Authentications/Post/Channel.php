<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\Channel\{Browser, ThreeRI};
use \StripeSDK\Enums\Type87;

final class Channel extends DTO
{
    public Browser $browser;

    public ThreeRI $three_r_i;

    #[Required]
    public Type87 $type;
}
