<?php

namespace App;

enum Role: string
{
    case USER = 'USER';
    case ADMIN = 'ADMIN';
    case COMMISSAIRE = 'COMMISSAIRE';
}
