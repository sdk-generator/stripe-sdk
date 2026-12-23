<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTokensBodyPersonDocuments extends DTO
{
    public PostTokensBodyPersonDocumentsCompanyAuthorization $company_authorization;

    public PostTokensBodyPersonDocumentsPassport $passport;

    public PostTokensBodyPersonDocumentsVisa $visa;
}
