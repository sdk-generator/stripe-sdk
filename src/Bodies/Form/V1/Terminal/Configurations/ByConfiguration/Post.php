<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Terminal\Configurations\ByConfiguration;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'bbpos_wisepad3' => 'nested',
        'bbpos_wisepos_e' => 'nested',
        'cellular' => 'nested',
        'expand' => 'nested',
        'offline' => 'nested',
        'reboot_window' => 'nested',
        'stripe_s700' => 'nested',
        'stripe_s710' => 'nested',
        'tipping' => 'nested',
        'verifone_m425' => 'nested',
        'verifone_p400' => 'nested',
        'verifone_p630' => 'nested',
        'verifone_ux700' => 'nested',
        'verifone_v660p' => 'nested',
        'wifi' => 'nested',
    ];

    protected const array VALIDATION = [
        'name' => [
            'maxLength' => 100,
        ],
    ];

    /**
     * An object containing device type specific settings for BBPOS WisePad 3 readers.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\BbposWisepad3DTO $bbpos_wisepad3;
    /**
     * An object containing device type specific settings for BBPOS WisePOS E readers.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\WiseposEDTO $bbpos_wisepos_e;
    /**
     * Configuration for cellular connectivity.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\ByConfigurationCellularDTO $cellular;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    /**
     * Name of the configuration
     */
    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }
    /**
     * Configurations for collecting transactions offline.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\ByConfigurationOfflineDTO $offline;
    /**
     * Reboot time settings for readers. that support customized reboot time configuration.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\RebootWindowDTO $reboot_window;
    /**
     * An object containing device type specific settings for Stripe S700 readers.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\StripeS700DTO $stripe_s700;
    /**
     * An object containing device type specific settings for Stripe S710 readers.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\StripeS710DTO $stripe_s710;
    /**
     * Tipping configurations for readers that support on-reader tips.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\ByConfigurationTippingDTO $tipping;
    /**
     * An object containing device type specific settings for Verifone M425 readers.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneM425DTO $verifone_m425;
    /**
     * An object containing device type specific settings for Verifone P400 readers.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneP400DTO $verifone_p400;
    /**
     * An object containing device type specific settings for Verifone P630 readers.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneP630DTO $verifone_p630;
    /**
     * An object containing device type specific settings for Verifone UX700 readers.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneUx700DTO $verifone_ux700;
    /**
     * An object containing device type specific settings for Verifone V660p readers.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneV660pDTO $verifone_v660p;
    /**
     * Configurations for connecting to a WiFi network.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\ByConfigurationWifiDTO $wifi;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'expand' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->expand = new \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection($value) : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
