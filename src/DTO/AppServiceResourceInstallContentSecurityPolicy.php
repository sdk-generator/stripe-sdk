<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;

final class AppServiceResourceInstallContentSecurityPolicy extends DTO
{
    #[Required]
    public Strings $connect_src;

    #[Required]
    public Strings $image_src;
}
