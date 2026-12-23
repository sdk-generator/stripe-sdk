<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsAccountPersonsPersonBodyDocuments extends DTO
{
    public PostAccountsAccountPersonsPersonBodyDocumentsCompanyAuthorization $company_authorization;

    public PostAccountsAccountPersonsPersonBodyDocumentsPassport $passport;

    public PostAccountsAccountPersonsPersonBodyDocumentsVisa $visa;
}
