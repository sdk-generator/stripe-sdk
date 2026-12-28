<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\{BusinessProfile, Features, LoginPage};

final class Post extends DTO
{
    public BusinessProfile $business_profile;

    public string $default_return_url;

    public StringMap $expand;

    #[Required]
    public Features $features;

    public LoginPage $login_page;

    public StringMap $metadata;

    public string $name;
}
