<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Invoice;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Invoice\SettingCustomField> */
final class SettingCustomFieldArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Invoice\SettingCustomField::class;
}
