<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsAccountPeoplePersonBodyDocuments extends DTO
{
    public PostAccountsAccountPeoplePersonBodyDocumentsCompanyAuthorization $company_authorization;

    public PostAccountsAccountPeoplePersonBodyDocumentsPassport $passport;

    public PostAccountsAccountPeoplePersonBodyDocumentsVisa $visa;
}
