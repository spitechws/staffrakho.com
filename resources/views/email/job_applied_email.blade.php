<p> Hey {{ $data['name'] }},</p>

<div>
    <p>Thanks for choosing, {{ config('app.name') }} for your dream jobs</p>
    <p>
        You have successfully applied on the job {{ $data['job_title'] }}".
    </p>
    <p>
        <a href="{{ $data['job_url'] }}">
            <h3>View Job</h3>
        </a>
    </p>
</div>


<div>
    <b>Best Regards</b>,<br>
    {{ config('app.name') }}
</div>


<div style="text-align: center">
    Powered By : {{ config('app.name') }}
</div>
