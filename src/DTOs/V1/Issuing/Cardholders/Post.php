<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Issuing\Cardholders\Post\PreferredLocales;
use \StripeSDK\DTOs\V1\Issuing\Cardholders\Post\{Billing, Company, Individual, SpendingControls};
use \StripeSDK\Enums\{CardholderType, FeedbackOptionStatus};

final class Post extends DTO
{
    #[Required]
    public Billing $billing;

    public Company $company;

    public string $email;

    public StringMap $expand;

    public Individual $individual;

    public StringMap $metadata;

    #[Required]
    public string $name;

    public string $phone_number;

    public PreferredLocales $preferred_locales;

    public SpendingControls $spending_controls;

    public FeedbackOptionStatus $status;

    public CardholderType $type;
}
