<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Apps;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Apps\Install> */
final class InstallArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Apps\Install::class;
}
