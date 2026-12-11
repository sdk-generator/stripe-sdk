<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Identity;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Identity\VerificationReport> */
final class VerificationReportArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Identity\VerificationReport::class;
}
