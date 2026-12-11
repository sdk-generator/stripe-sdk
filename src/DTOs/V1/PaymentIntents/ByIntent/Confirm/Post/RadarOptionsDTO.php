<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post;

/**
 * radar_options_with_peval_options
 *
 * Options to configure Radar. Learn more about [Radar Sessions](https://docs.stripe.com/radar/radar-session).
 */
final class RadarOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'referrer' => [
            'maxLength' => 5000,
        ],
        'session' => [
            'maxLength' => 5000,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $referrer {
        set {
            $this->assigning('referrer', $value);
            $this->referrer = $value;
        }
    }
    public string $session {
        set {
            $this->assigning('session', $value);
            $this->session = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'referrer' => $value === '' ? $this->referrer = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->referrer = $value : parent::assignMember($name, $value)),
            'session' => is_string($value) ? $this->session = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
