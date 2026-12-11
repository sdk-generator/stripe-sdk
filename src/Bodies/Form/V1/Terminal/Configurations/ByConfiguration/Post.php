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
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\BbposWisepad3DTO|\SDKGenerator\Runtime\Clear $bbpos_wisepad3;
    /**
     * An object containing device type specific settings for BBPOS WisePOS E readers.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\WiseposEDTO|\SDKGenerator\Runtime\Clear $bbpos_wisepos_e;
    /**
     * Configuration for cellular connectivity.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\ByConfigurationCellularDTO|\SDKGenerator\Runtime\Clear $cellular;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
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
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\ByConfigurationOfflineDTO|\SDKGenerator\Runtime\Clear $offline;
    /**
     * Reboot time settings for readers. that support customized reboot time configuration.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\RebootWindowDTO|\SDKGenerator\Runtime\Clear $reboot_window;
    /**
     * An object containing device type specific settings for Stripe S700 readers.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\StripeS700DTO|\SDKGenerator\Runtime\Clear $stripe_s700;
    /**
     * An object containing device type specific settings for Stripe S710 readers.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\StripeS710DTO|\SDKGenerator\Runtime\Clear $stripe_s710;
    /**
     * Tipping configurations for readers that support on-reader tips.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\ByConfigurationTippingDTO|\SDKGenerator\Runtime\Clear $tipping;
    /**
     * An object containing device type specific settings for Verifone M425 readers.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneM425DTO|\SDKGenerator\Runtime\Clear $verifone_m425;
    /**
     * An object containing device type specific settings for Verifone P400 readers.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneP400DTO|\SDKGenerator\Runtime\Clear $verifone_p400;
    /**
     * An object containing device type specific settings for Verifone P630 readers.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneP630DTO|\SDKGenerator\Runtime\Clear $verifone_p630;
    /**
     * An object containing device type specific settings for Verifone UX700 readers.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneUx700DTO|\SDKGenerator\Runtime\Clear $verifone_ux700;
    /**
     * An object containing device type specific settings for Verifone V660p readers.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneV660pDTO|\SDKGenerator\Runtime\Clear $verifone_v660p;
    /**
     * Configurations for connecting to a WiFi network.
     */
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\ByConfigurationWifiDTO|\SDKGenerator\Runtime\Clear $wifi;
}
