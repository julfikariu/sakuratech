<x-mail::message>
# Welcome to Sakura Tech, {{ $user->name }}!

We're excited to have you on board. Your account has been successfully created.

You can now log in to your dashboard to manage your projects and invoices.

<x-mail::button :url="config('app.frontend_url') . '/auth/login'">
Go to Dashboard
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
