<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\{BusinessProfile, Features, LoginPage};

final class Post extends DTO
{
    public bool $active;

    public BusinessProfile $business_profile;

    public string $default_return_url;

    public StringMap $expand;

    public Features $features;

    public LoginPage $login_page;

    public string|stdClass $metadata;

    public string $name;
}
