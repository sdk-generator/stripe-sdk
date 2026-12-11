<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * TerminalConfigurationConfigurationResourceCurrencySpecificConfig
 */
final class TerminalConfigurationConfigurationResourceCurrencySpecificConfig extends \SDKGenerator\Runtime\DTO
{
    /**
     * Fixed amounts displayed when collecting a tip
     */
    public ?\TypedArray\IntegerArray $fixed_amounts;
    /**
     * Percentages displayed when collecting a tip
     */
    public ?\TypedArray\IntegerArray $percentages;
    /**
     * Below this amount, fixed amounts will be displayed; above it, percentages will be displayed
     */
    public int $smart_tip_threshold;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fixed_amounts' => $value === null ? $this->fixed_amounts = null : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->fixed_amounts = $list : parent::assignMember($name, $value)),
            'percentages' => $value === null ? $this->percentages = null : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->percentages = $list : parent::assignMember($name, $value)),
            'smart_tip_threshold' => is_int($value) ? $this->smart_tip_threshold = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
