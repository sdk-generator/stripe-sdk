<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Person;

/**
 * person_additional_tos_acceptances_specs
 */
final class TosAcceptancesDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Tokens\Post\Person\AdditionalTosAcceptances\AcceptancesAccountDTO $account;
}
