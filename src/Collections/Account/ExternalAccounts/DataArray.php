<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Account\ExternalAccounts;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Account\ExternalAccounts\DataDTO> */
final class DataArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Account\ExternalAccounts\DataDTO::class;
}
