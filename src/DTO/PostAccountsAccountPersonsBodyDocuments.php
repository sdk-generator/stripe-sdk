<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsAccountPersonsBodyDocuments extends DTO
{
    public PostAccountsAccountPersonsBodyDocumentsCompanyAuthorization $company_authorization;

    public PostAccountsAccountPersonsBodyDocumentsPassport $passport;

    public PostAccountsAccountPersonsBodyDocumentsVisa $visa;
}
