<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Person;

/**
 * person_documents_specs
 */
final class PersonDocumentsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Tokens\Post\Person\Documents\CompanyAuthorizationDTO $company_authorization;
    public \StripeSDK\DTOs\V1\Tokens\Post\Person\Documents\DocumentsPassportDTO $passport;
    public \StripeSDK\DTOs\V1\Tokens\Post\Person\Documents\DocumentsVisaDTO $visa;
}
