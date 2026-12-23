<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Settings;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Tax\Settings\Post\{Defaults, HeadOffice};

final class Post extends DTO
{
    public Defaults $defaults;

    public StringMap $expand;

    public HeadOffice $head_office;
}
