<?php

namespace App\Models;

use App\Models\Base\StateBase;

class State extends StateBase
{

    public function indianStates()
    {
        return self::where(['country_id' => 101])->get();
    }
}
