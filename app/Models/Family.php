<?php

namespace App\Models;

use App\Models\Base\FamilyBase;

class Family extends FamilyBase
{
    public static function list($aWhere)
    {
        return self::where($aWhere)->get();
    }
}
