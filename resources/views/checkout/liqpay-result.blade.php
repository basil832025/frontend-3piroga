@extends(front_view('layouts.app'))

@php
    $paid = filled($order->paid_at);
    $locale = app()->getLocale();
    [$title, $message, $refresh, $viewOrder] = match ($locale) {
        'ru' => $paid
            ? ['Оплачено', 'Оплата заказа подтверждена.', 'Обновить статус', 'Посмотреть заказ']
            : ['Оплата ещё не подтверждена', 'Если вы отменили оплату, эта попытка не завершена. Если вы оплатили заказ, подождите немного и обновите статус.', 'Обновить статус', 'Посмотреть заказ'],
        'en' => $paid
            ? ['Paid', 'Payment for your order has been confirmed.', 'Refresh status', 'View order']
            : ['Payment not yet confirmed', 'If you cancelled the payment, this attempt was not completed. If you paid, wait a moment and refresh the status.', 'Refresh status', 'View order'],
        default => $paid
            ? ['Оплачено', 'Оплату замовлення підтверджено.', 'Оновити статус', 'Переглянути замовлення']
            : ['Оплату ще не підтверджено', 'Якщо ви скасували оплату, цю спробу не завершено. Якщо ви оплатили замовлення, зачекайте трохи й оновіть статус.', 'Оновити статус', 'Переглянути замовлення'],
    };

    $isLocalized = in_array($locale, ['ru', 'en'], true);
    $routeName = $paid ? 'checkout.success' : 'checkout.pay.liqpay.result';
    $actionUrl = $isLocalized
        ? route('localized.'.$routeName, ['locale' => $locale, 'order' => $order])
        : route($routeName, ['order' => $order]);
@endphp

@section('title', $title)

@section('content')
    <div class="mx-auto desk:w-[1208px] max-w-full px-2 py-6">
        <h1 class="mb-4 text-2xl font-semibold">{{ $title }}</h1>
        <p class="mb-6">{{ $message }}</p>

        <a href="{{ $actionUrl }}" class="inline-flex rounded-lg bg-[#FF7500] px-5 py-3 font-semibold text-white">
            {{ $paid ? $viewOrder : $refresh }}
        </a>
    </div>
@endsection
