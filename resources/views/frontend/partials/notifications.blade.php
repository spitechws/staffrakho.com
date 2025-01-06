@if (isset($notifications['new_message_count']) && isset($notifications['messages']))
    <i class="fa-regular fa-bell notification-icon px-3"></i>
    @php
        $new_message_count = $notifications['new_message_count'];
        $messages = $notifications['messages'];
    @endphp
    @if ($new_message_count > 0)
        <span class="notification-counter">{{ $new_message_count }}</span>
    @endif
    <ul class="notification-dropdown dropdown">
        @if ($new_message_count > 0)
            <div class="notification-heading">
                You have {{ $new_message_count }} new notifications <button><a href="{{ route('notifications') }}">View
                        All</a></button>
            </div>
            <hr />
        @endif
        @foreach ($messages as $row)
            <div class="notification-content">
                <div class="notification-main d-flex">
                    <div class="notification-matter">
                        <h4>{{ getSubString($row->summary??'', 20) }}</h4>
                        <div class="notification-recieved">{{ getSubString($row->message??'', 100) }}</div>
                    </div>
                </div>
            </div>
            <hr />
        @endforeach
        <div class="text-center"> <a href="{{ route('notifications') }}">Show All Notifications</a></div>
    </ul>
@endif
