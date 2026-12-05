@component('mail::message')
# Thank you for your purchase!

Hi **{{ $order->user->name }}**,

Your order **#{{ $order->order_number }}** has been processed successfully. Below are your purchased digital assets:

@component('mail::table')
| Asset Title | Price |
| :--- | :--- |
@foreach($order->items as $item)
| **{{ $item->project_title }}** | ${{ number_format($item->price, 2) }} |
@endforeach
@endcomponent

**Total Amount Paid:** **${{ number_format($order->total_amount, 2) }}**

@component('mail::button', ['url' => route('user.orders.show', $order->id)])
View Order & Download ZIP
@endcomponent

If you need any assistance, feel free to contact our support team.

Thanks,<br>
**{{ config('app.name') }} Team**
@endcomponent
