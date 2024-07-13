<style>
    .body {
        background-color: green;
    }
</style>
<div class="body">
    <p>Hi {{ $param['name'] }},</p>
    <p>This is your password reset mail for the app {{ config('app.name') }}</p>
    <p>OTP for email update : {{$param['otp']}}</p>
</div>
