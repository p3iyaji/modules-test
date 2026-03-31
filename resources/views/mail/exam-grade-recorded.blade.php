<x-mail::message>
# Introduction

Hello {{ $student }}
Your grade of {{ $grade }} for {{ $course }} has been recorded successfully.
And it has been sent to your email address {{ $email }}.

<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
