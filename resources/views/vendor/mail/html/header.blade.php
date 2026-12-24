@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block; color: #fffdf8; text-decoration: none;">
@if (trim($slot) === 'Laravel')
<img src="https://laravel.com/img/notification-logo-v2.1.png" class="logo" alt="Laravel Logo">
@else
{!! $slot !!}
@endif
</a>
</td>
</tr>
<tr>
<td class="element-bar" style="font-size: 0; height: 9px; line-height: 0;">
<span style="display: inline-block; width: 20%; height: 9px; background-color: #1d4e89;"></span><span style="display: inline-block; width: 20%; height: 9px; background-color: #fffdf8;"></span><span style="display: inline-block; width: 20%; height: 9px; background-color: #b33a3a;"></span><span style="display: inline-block; width: 20%; height: 9px; background-color: #2f7a4d;"></span><span style="display: inline-block; width: 20%; height: 9px; background-color: #e0b43a;"></span>
</td>
</tr>
