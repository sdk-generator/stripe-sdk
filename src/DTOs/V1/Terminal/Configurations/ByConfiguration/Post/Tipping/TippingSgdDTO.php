<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Tipping;

/**
 * currency_specific_config
 */
final class TippingSgdDTO extends \SDKGenerator\Runtime\DTO
{
    public \TypedArray\IntegerArray $fixed_amounts;
    public \TypedArray\IntegerArray $percentages;
    public int $smart_tip_threshold;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fixed_amounts' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->fixed_amounts = $list : parent::assignMember($name, $value),
            'percentages' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->percentages = $list : parent::assignMember($name, $value),
            'smart_tip_threshold' => is_int($value) ? $this->smart_tip_threshold = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
