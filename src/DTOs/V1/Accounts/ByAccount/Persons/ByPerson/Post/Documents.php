<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post\Documents\{CompanyAuthorization, Passport, Visa};

final class Documents extends DTO
{
    public CompanyAuthorization $company_authorization;

    public Passport $passport;

    public Visa $visa;
}
