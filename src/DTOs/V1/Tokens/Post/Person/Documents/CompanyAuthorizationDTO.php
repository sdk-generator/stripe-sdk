<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Person\Documents;

/**
 * documents_param
 */
final class CompanyAuthorizationDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\V1\Tokens\Post\Person\Documents\CompanyAuthorization\AuthorizationFilesCollection $files;
}
