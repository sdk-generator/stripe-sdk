<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Identity;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Identity\VerificationSession> */
final class VerificationSessionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Identity\VerificationSession::class;
}
