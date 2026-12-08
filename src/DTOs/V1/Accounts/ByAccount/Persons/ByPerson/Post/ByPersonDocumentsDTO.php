<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post;

/**
 * person_documents_specs
 *
 * Documents that may be submitted to satisfy various informational requests.
 */
final class ByPersonDocumentsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post\Documents\CompanyAuthorizationDTO $company_authorization;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post\Documents\DocumentsPassportDTO $passport;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post\Documents\DocumentsVisaDTO $visa;
}
