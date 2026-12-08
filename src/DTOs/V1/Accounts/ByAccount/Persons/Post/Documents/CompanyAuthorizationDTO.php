<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\Post\Documents;

/**
 * documents_param
 */
final class CompanyAuthorizationDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\V1\Accounts\ByAccount\Persons\Post\Documents\CompanyAuthorization\AuthorizationFilesCollection $files;
}
