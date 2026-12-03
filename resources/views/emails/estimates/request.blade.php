@component('mail::message')
# Thank You for Your Interest in Segal Counselling & Wellness

Dear {{ $estimate->name }},

We've received your quotation request and are excited to work with you.

## Your Quotation Summary

@component('mail::table')
| Service | Price |
|:--------|------:|
@foreach($services as $estimateService)
| {{ $estimateService->service->name }} | R{{ number_format($estimateService->price, 2) }} |
@endforeach
| **Total Estimate** | **R{{ number_format($estimate->total_amount, 2) }}** |
@endcomponent

Please note: The prices listed above are estimates based on the services you selected. Final pricing may vary after we discuss your specific requirements in detail.


@component('mail::button', ['url' => config('app.url')])
Visit Our Website
@endcomponent

If you have any questions in the meantime, please don't hesitate to contact us.

Thank you for choosing Segal Counselling & Wellness!

Regards,<br>
{{ config('app.name') }} Team
@endcomponent