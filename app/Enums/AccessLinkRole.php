<?php

namespace App\Enums;

enum AccessLinkRole: string
{
    case Verify = 'verify';
    case Manage = 'manage';
    case RecipientOpen = 'recipient_open';
    case SenderOpen = 'sender_open';
    case OptOut = 'opt_out';
    case Report = 'report';
}
