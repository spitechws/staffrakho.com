<div>
    Hey {{ $data['friend_name'] }},<br>
</div>

<div>
    <p>
        Hope you're doing well! I just wanted to drop a quick note to say that I'm thrilled to recommend you for the
        "{{ $data['title'] }}" position at {{ $data['cname'] }}. Your profile "{{ $data['position'] }}" are impressive
        and would
        be a great fit.
    </p>
    <p>
        <a href="{{ $data['jobUrl'] }}">
            <h3>View Job</h3>
        </a>
    </p>

</div>


<div>
    <b>Best Regards</b>,<br>
    {{ $data['your_name'] }}<br>
    {{ $data['your_email'] }}
</div>


<div style="text-align: center">
    Powered By : {{ config('app.name') }}
</div>
