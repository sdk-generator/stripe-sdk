<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\Category;

final class PostBillingCreditGrantsBody extends DTO
{
    #[Required]
    public PostBillingCreditGrantsBodyAmount $amount;

    #[Required]
    public PostBillingCreditGrantsBodyApplicabilityConfig $applicability_config;

    public Category $category;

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
