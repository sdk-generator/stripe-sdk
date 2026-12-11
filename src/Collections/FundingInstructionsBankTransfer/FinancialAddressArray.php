<?php

declare(strict_types=1);

namespace StripeSDK\Collections\FundingInstructionsBankTransfer;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\FundingInstructionsBankTransfer\FinancialAddress> */
final class FinancialAddressArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\FundingInstructionsBankTransfer\FinancialAddress::class;
}
