<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\Post\Documents;

/**
 * documents_param
 */
final class DocumentsVisaDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\V1\Accounts\ByAccount\Persons\Post\Documents\Visa\VisaFilesCollection $files;
}
