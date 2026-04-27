<?php

namespace App\Enums;

enum AppPermission: string
{
    case ViewUser = 'view user';
    case CreateUser = 'create user';
    case UpdateUser = 'update user';
    case DeleteUser = 'delete user';

    case ViewRole = 'view role';
    case CreateRole = 'create role';
    case UpdateRole = 'update role';
    case DeleteRole = 'delete role';

    case ViewPermission = 'view permission';
    case CreatePermission = 'create permission';
    case UpdatePermission = 'update permission';
    case DeletePermission = 'delete permission';
}
