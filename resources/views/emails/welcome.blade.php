@component('mail::message')
# Welcome to {{ config('app.name') }}!

Hi **{{ $user->name }}**,

Thank you for joining **ProjectHub Marketplace**! We are thrilled to have you as part of our developer community.

With your new account, you can:
- Explore premium full-stack scripts, UI kits, and mobile apps.
- Purchase digital source code with instant file access.
- Manage your wishlists, orders, and security settings.

@component('mail::button', ['url' => route('marketplace.index')])
Explore Marketplace Assets
@endcomponent

Happy coding,<br>
**{{ config('app.name') }} Team**
@endcomponent
