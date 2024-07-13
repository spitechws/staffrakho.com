<?php

namespace App\Custom;

use Exception;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Http;

class SmsApi
{

    private $mobile;
    private $templateId;
    private $route;
    private $templateVariablesValues;

    static function getClient()
    {
        return new SmsApi();
    }

    private function getApiURL()
    {
        $url = 'http://www.alots.in/sms-panel/api/http/index.php?';
        $aConfig = [
            "username" => "FarmerShopOTP",
            "apikey" => "E2313-5EF08",
            "apirequest" => "Template",
            "sender" => "FRSHPT",
            "mobile" => $this->mobile,
            "TemplateID" => $this->templateId,
            "Values" => $this->templateVariablesValues,
            "route" => $this->route,
            "format" => "JSON"
        ];
        $queryParams = http_build_query($aConfig);
        $url .= '&' . $queryParams;
        return $url;
    }

    public function sendOTP($mobile, $otp, $otp_expiry_time_minute = "20", $show_response = 0)
    {
        $this->templateId = "1407167955704586065";
        $this->route = "OTP";
        $this->templateVariablesValues = $otp . "," . $otp_expiry_time_minute;
        $this->mobile = $mobile;
        $response = Http::get(self::getApiURL());     
        if ($show_response) {
            debug($response);
        }
    }
}
