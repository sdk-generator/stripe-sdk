<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type87;

final class PostThreeDSecureAuthenticationsBodyChannel extends DTO
{
    public PostThreeDSecureAuthenticationsBodyChannelBrowser $browser;

    public PostThreeDSecureAuthenticationsBodyChannelThreeRI $three_r_i;

    #[Required]
    public Type87 $type;
}
