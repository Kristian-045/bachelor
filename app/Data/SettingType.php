<?php

namespace App\Data;

enum SettingType: string
{
    case STRING = 'string';
    case INT = 'int';
    case BOOL = 'bool';
    case DATE = 'date';
}
