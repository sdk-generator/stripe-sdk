<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostIssuingCardholdersCardholderBodyPreferredLocales, StringMap};
use \StripeSDK\Enums\Status7;

final class PostIssuingCardholdersCardholderBody extends DTO
{
    public PostIssuingCardholdersCardholderBodyBilling $billing;

    public PostIssuingCardholdersCardholderBodyCompany $company;

    public string $email;

    public StringMap $expand;

    public PostIssuingCardholdersCardholderBodyIndividual $individual;

    public StringMap $metadata;

    public string $phone_number;

    public PostIssuingCardholdersCardholderBodyPreferredLocales $preferred_locales;

    public PostIssuingCardholdersCardholderBodySpendingControls $spending_controls;

    public Status7 $status;
}
