<?php

namespace App;

enum Role: string
{
    case USER = 'ROLE_USER';
    case ADMIN = 'ROLE_ADMIN';
    case COMMISSAIRE = 'ROLE_COMMISSAIRE';
}
