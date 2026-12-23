<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostIssuingCardholdersBodyPreferredLocales, StringMap};
use \StripeSDK\Enums\{AccountHolderType, Status7};

final class PostIssuingCardholdersBody extends DTO
{
    #[Required]
    public PostIssuingCardholdersBodyBilling $billing;

    public PostIssuingCardholdersBodyCompany $company;

    public string $email;

    public StringMap $expand;

    public PostIssuingCardholdersBodyIndividual $individual;

    public StringMap $metadata;

    #[Required]
    public string $name;

    public string $phone_number;

    public PostIssuingCardholdersBodyPreferredLocales $preferred_locales;

    public PostIssuingCardholdersBodySpendingControls $spending_controls;

    public Status7 $status;

    public AccountHolderType $type;
}
