<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ThreeDSecureStandaloneResourceChannelType: string
{
    case Browser = 'browser';
    case ThreeRI = 'three_r_i';
}
