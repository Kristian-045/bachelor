<?php

namespace App\Data;

enum ServiceStatus: string
{
    case SUCCESS = 'success';
    case WARNING = 'warning';
    case ERROR = 'error';
}
