<?php

namespace App\Enums;

enum DeliveryPartyStatus: string
{
    case NotApplicable = 'not_applicable';
    case Pending = 'pending';
    case Delivered = 'delivered';
    case Failed = 'failed';
    case SuppressedOptOut = 'suppressed_opt_out';
}
