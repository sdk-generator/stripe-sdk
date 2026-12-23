<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsAccountPeoplePersonBodyVerification extends DTO
{
    public PostAccountsAccountPeoplePersonBodyVerificationAdditionalDocument $additional_document;

    public PostAccountsAccountPeoplePersonBodyVerificationDocument $document;
}
