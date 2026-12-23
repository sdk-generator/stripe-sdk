<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostIssuingCardholdersCardholderBodyPreferredLocales, StringMap};
use \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\{Billing, Company, Individual, SpendingControls};
use \StripeSDK\Enums\V1\Issuing\Cardholders\ByCardholder\PostStatus;

final class Post extends DTO
{
    public Billing $billing;

    public Company $company;

    public string $email;

    public StringMap $expand;

    public Individual $individual;

    public StringMap $metadata;

    public string $phone_number;

    public PostIssuingCardholdersCardholderBodyPreferredLocales $preferred_locales;

    public SpendingControls $spending_controls;

    public PostStatus $status;
}
