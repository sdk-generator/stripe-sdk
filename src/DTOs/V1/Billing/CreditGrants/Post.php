<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\CreditGrants;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Billing\CreditGrants\Post\{Amount, ApplicabilityConfig};
use \StripeSDK\Enums\V1\Billing\CreditGrants\PostCategory;

final class Post extends DTO
{
    #[Required]
    public Amount $amount;

    #[Required]
    public ApplicabilityConfig $applicability_config;

    public PostCategory $category;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public int $effective_at;

    public StringMap $expand;

    public int $expires_at;

    public StringMap $metadata;

    #[Length(max: 100)]
    public string $name;

    public int $priority;
}
