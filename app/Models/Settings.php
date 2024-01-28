<?php

namespace App\Models;

use App\Models\Base\SettingsBase;
use Illuminate\Http\Request;

class Settings extends SettingsBase
{
    public function saveSettings(array $data)
    {

        foreach ($data as $key => $value)
        {
            if (in_array($key, array_keys(SETTINGS)))
            {
                $model = self::where('name', $key)->first();
                if (empty($model->id))
                {
                    $model = new self();
                    $model->name = $key;
                }
                $model->value = $value;
                $model->save();
            }
        }
    }
}
