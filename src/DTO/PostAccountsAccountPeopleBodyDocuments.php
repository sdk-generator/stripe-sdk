<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsAccountPeopleBodyDocuments extends DTO
{
    public PostAccountsAccountPeopleBodyDocumentsCompanyAuthorization $company_authorization;

    public PostAccountsAccountPeopleBodyDocumentsPassport $passport;

    public PostAccountsAccountPeopleBodyDocumentsVisa $visa;
}
