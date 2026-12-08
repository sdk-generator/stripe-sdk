<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\ById\Post;

/**
 * external_account_documents_param
 *
 * Documents that may be submitted to satisfy various informational requests.
 */
final class ByIdDocumentsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\ById\Post\Documents\OwnershipVerificationDTO $bank_account_ownership_verification;
}
