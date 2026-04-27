<?php

namespace App\Enums;

enum AppRole: string
{
    case Developer = 'developer';
    case Admin = 'admin';
    case GeneralManager = 'GM';
    case Staff = 'staff';
    case User = 'user';
    case AdminHre = 'admin-HRE';
    case UserHre = 'user-HRE';
}
