<?php

namespace App;

enum PostTypeEnum : string
{
    case DRAFT = 'DRAFT';
    case PUBLISH = 'PUBLISH';
    case PRIVATE = 'PRIVATE';
    case SCHEDULE = 'SCHEDULE';
}
