<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsAccountPeopleBodyVerification extends DTO
{
    public PostAccountsAccountPeopleBodyVerificationAdditionalDocument $additional_document;

    public PostAccountsAccountPeopleBodyVerificationDocument $document;
}
