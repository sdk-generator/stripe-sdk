<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post\Documents;

/**
 * documents_param
 */
final class DocumentsPassportDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\V1\Accounts\ByAccount\Persons\ByPerson\Post\Documents\Passport\PassportFilesCollection $files;
}
