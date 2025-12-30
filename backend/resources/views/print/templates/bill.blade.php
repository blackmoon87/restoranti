@extends('print.layout')

@php
    $isNarrow = (int)($profile['paper_width_mm'] ?? 80) <= 58;

    $order = (array)data_get($payload, 'order', []);
    $branch = (array)data_get($payload, 'branch', []);
    $customer = (array)data_get($payload, 'customer', []);
    $table = data_get($payload, 'table');
    $discount = data_get($payload, 'discount');
    $products = collect(data_get($payload, 'products', []));
    $taxes = collect(data_get($payload, 'taxes', []));
    $payments = collect(data_get($payload, 'payments', []));

    $currencySubunit = (int)data_get($payload, 'currency_subunit', 2);
    $fmt = fn($n) => number_format((float)($n ?? 0), $currencySubunit, '.', '');
    $logo = data_get($branch, 'logo');
@endphp

@section('title', 'Bill')

@section('header')
    @if(!empty($logo))
        <img class="logo" src="data:image/svg+xml;base64,{{ $logo }}" alt="Logo">
    @endif
    <div class="brand">
        <div class="brand-name">{{ data_get($branch, 'name') ?: data_get($branch, 'legal_name') }}</div>
        <div class="title" style="margin-top: 1mm;">BILL</div>
        @if(data_get($branch, 'address_line1'))
            <div class="brand-sub">{{ data_get($branch, 'address_line1') }}</div>
        @endif
        <div class="brand-sub">
            @if(data_get($branch, 'phone'))
                {{ data_get($branch, 'phone') }}
            @endif
            @if(data_get($branch, 'email'))
                · {{ data_get($branch, 'email') }}
            @endif
        </div>
    </div>

    <hr class="hr">

    <div class="doc-card">
        <div class="doc-head">
            <div class="doc-head-top">
                @if(data_get($order, 'type'))
                    <span class="badge">{{ data_get($order, 'type') }}</span>
                @endif
            </div>

            <div class="doc-id">
                #{{ data_get($order, 'order_number') ?: (data_get($order, 'reference_no') ?: '—') }}
            </div>

            <div class="doc-subline">
                @if(data_get($order, 'order_date'))
                    <span>{{ data_get($order, 'order_date') }}</span>
                @endif
                @if(!empty($table))
                    <span>Table {{ data_get($table, 'name') }}</span>
                @endif
            </div>

            <div class="doc-info">
                @if(data_get($customer, 'name'))
                    <div class="info">
                        <div class="label">Customer</div>
                        <div class="value">{{ data_get($customer, 'name') }}</div>
                    </div>
                @endif
                @if(data_get($customer, 'phone'))
                    <div class="info">
                        <div class="label">Phone</div>
                        <div class="value">{{ data_get($customer, 'phone') }}</div>
                    </div>
                @endif
                @if(data_get($order, 'car_plate') || data_get($order, 'car_description'))
                    <div class="info">
                        <div class="label">Vehicle</div>
                        <div class="value">
                            {{ data_get($order, 'car_plate') }}
                            @if(data_get($order, 'car_description'))
                                · {{ data_get($order, 'car_description') }}
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <hr class="hr">
@endsection

@section('content')
    <div class="section-title">Items</div>
    @if(!$isNarrow)
        <div class="xsmall bold muted"
             style="display:flex; gap: 2mm; padding: 1mm 0; border-bottom: 1px solid var(--line);">
            <div style="flex: 1 1 auto;">Description</div>
            <div style="width: 10mm; text-align: right;">Qty</div>
            <div style="width: 18mm; text-align: right;">Amount</div>
        </div>
    @endif
    <div class="items">
        @foreach($products as $p)
            @php
                $p = (array)$p;
                $options = collect(data_get($p, 'options', []));
                $qty = (float)data_get($p, 'quantity', 0);
                $unitPrice = (float)data_get($p, 'unit_price', 0);
                $lineTotal = (float)(data_get($p, 'total') ?? data_get($p, 'subtotal') ?? 0);
            @endphp
            <div class="item">
                @if($isNarrow)
                    <div class="item-top">
                        <div class="item-name">{{ data_get($p, 'name') }}</div>
                        <div class="item-meta">{{ $fmt($lineTotal) }}</div>
                    </div>
                    <div class="kv xsmall" style="margin-top: 1mm;">
                        <div class="k">{{ rtrim(rtrim($fmt($qty), '0'), '.') }} × {{ $fmt($unitPrice) }}</div>
                        <div class="v"></div>
                    </div>
                @else
                    <div style="display:flex; gap: 2mm; align-items: flex-start;">
                        <div style="flex: 1 1 auto;">
                            <div class="item-name">{{ data_get($p, 'name') }}</div>
                            <div class="muted xsmall">
                                Unit: {{ $fmt($unitPrice) }}
                                @if(!is_null(data_get($p, 'tax_total')) && (float)data_get($p, 'tax_total') > 0)
                                    · Tax: {{ $fmt(data_get($p, 'tax_total')) }}
                                @endif
                            </div>
                        </div>
                        <div
                            style="width: 10mm; text-align:right; font-weight: 700;">{{ rtrim(rtrim($fmt($qty), '0'), '.') }}</div>
                        <div style="width: 18mm; text-align:right; font-weight: 800;">{{ $fmt($lineTotal) }}</div>
                    </div>
                @endif

                @if($options->isNotEmpty())
                    <div class="item-sub xsmall">
                        @foreach($options as $opt)
                            @php
                                $opt = (array)$opt;
                                $values = collect(data_get($opt, 'values', []));
                                $labels = $values->pluck('label')->filter()->implode(', ');
                                $optPrice = (float)$values->sum('price');
                            @endphp
                            <div class="item-option">
                                + {{ data_get($opt, 'name') }}: {{ $labels }}
                                @if($optPrice > 0)
                                    <span class="muted">({{ $fmt($optPrice) }})</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <hr class="hr">
    <div class="section-title">Summary</div>
    <div class="box">
        <div class="totals">
            @if(!is_null(data_get($order, 'subtotal')))
                <div class="kv">
                    <div class="k">Subtotal</div>
                    <div class="v">{{ $fmt(data_get($order, 'subtotal')) }}</div>
                </div>
            @endif
            @if(!empty($discount))
                <div class="kv">
                    <div class="k">Discount ({{ data_get($discount, 'name') }})</div>
                    <div class="v">-{{ $fmt(data_get($discount, 'amount')) }}</div>
                </div>
            @endif
            @foreach($taxes as $tax)
                <div class="kv">
                    <div class="k">{{ data_get($tax, 'name') }}</div>
                    <div class="v">{{ $fmt(data_get($tax, 'amount')) }}</div>
                </div>
            @endforeach
            <hr class="hr" style="margin: 2mm 0;">
            @if(!is_null(data_get($order, 'total')))
                <div class="kv">
                    <div class="k bold">Total</div>
                    <div class="v bold">{{ $fmt(data_get($order, 'total')) }}</div>
                </div>
            @endif
            @if(!is_null(data_get($order, 'due_amount')) && (float)data_get($order, 'due_amount') > 0)
                <div class="kv">
                    <div class="k bold">Due</div>
                    <div class="v bold">{{ $fmt(data_get($order, 'due_amount')) }}</div>
                </div>
            @endif
        </div>
    </div>

    @if($payments->isNotEmpty())
        <hr class="hr">
        <div class="section-title">Payment Summary</div>
        @foreach($payments as $pay)
            @php
                $method = (string)data_get($pay, 'method', '');
                $type = strtolower((string)data_get($pay, 'type', ''));
                $isRefund = str_contains($type, 'refund');
                $transactionId = (string)data_get($pay, 'transaction_id', '');
            @endphp
            <div class="kv" style="align-items: flex-start;">
                <div class="k">
                    <div class="bold">{{ $method }}@if($isRefund)
                            (Refund)
                        @endif</div>
                    @if(!empty($transactionId))
                        <div class="xsmall" style="margin-top: .6mm;">
                            <span class="muted">Transaction ID:</span>
                            <span style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, \"
                                  Liberation Mono\", monospace; font-weight: 700; letter-spacing: .3px;">
                            {{ $transactionId }}
                            </span>
                        </div>
                    @endif
                </div>
                <div class="v">{{ $fmt(data_get($pay, 'amount')) }}</div>
            </div>
        @endforeach
    @endif
@endsection

@section('footer')
    @if(data_get($order, 'notes'))
        <hr class="hr">
        <div class="section-title">Notes</div>
        <div class="notes small">{{ data_get($order, 'notes') }}</div>
    @endif
    <hr class="hr">
    <div class="center muted small">Thank you for your visit</div>
@endsection
