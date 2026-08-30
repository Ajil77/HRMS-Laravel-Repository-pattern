<?php

namespace App\Enum;

enum TaskStatus: string
{
    //

    case INPROGRESS = 'inprogress';
    case COMPLETED = 'completed';
    case PENDING = 'pending';
    case ONHOLD = 'onhold';

}
