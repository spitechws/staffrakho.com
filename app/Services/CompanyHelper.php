<?php

namespace App\Services;

use App\Models\Company;

class CompanyHelper
{

    public static function checkCompanyExist($cname)
    {
        return !is_null(Company::where('cname', $cname)->first());
    }
}
