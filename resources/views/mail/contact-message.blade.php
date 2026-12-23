<x-mail::message>
# A message from the website

**From:** {{ $payload['name'] }} ({{ $payload['email'] }})

{{ $payload['message'] }}
</x-mail::message>
