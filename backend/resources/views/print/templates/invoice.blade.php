@extends('print.layout')

@php
    $isNarrow = (int)($profile['paper_width_mm'] ?? 80) <= 58;
    $fmt = fn($n) => number_format((float)($n ?? 0), data_get($payload, 'currency_subunit', 2), '.', '');

    $branch = (array)data_get($payload, 'branch', []);
    $seller = (array)data_get($payload, 'seller', []);
    $buyer = (array)data_get($payload, 'buyer', []);
    $issuedAt = (array)data_get($payload, 'issued_at', []);

    $lines = collect(data_get($payload, 'lines', []));
    $taxes = collect(data_get($payload, 'taxes', []));
    $discounts = collect(data_get($payload, 'discounts', []));
    $allocations = collect(data_get($payload, 'allocations', []));

    $logo = data_get($branch, 'logo');
    $qrcode = data_get($payload, 'qrcode');
@endphp

@section('title', 'Invoice')

@section('header')
    @if(!empty($logo))
        <img class="logo" src="data:image/svg+xml;base64,{{ $logo }}" alt="Logo">
    @endif

    <div class="center">
        <div class="bold">{{ data_get($seller, 'legal_name') ?:"-"}}</div>
        <div class="bold">{{ data_get($branch, 'name') }}</div>

        <div class="title" style="margin-top: 1mm;">Invoice</div>
        <div class="bold" style="font-size: 1.15em; margin-top: 1mm;">
            #{{ data_get($payload, 'invoice_number') ?: '—' }}
        </div>
        @if(data_get($issuedAt, 'full_date'))
            <div class="muted small" style="margin-top: 1mm;">
                Issued: {{ data_get($issuedAt, 'full_date') }}
            </div>
        @endif
    </div>

    <hr class="hr">
@endsection

@section('content')
    <div class="section-title">Seller / Buyer</div>
    @if($isNarrow)
        <div class="box" style="margin-bottom: 2mm;">
            <div class="section-title" style="margin-bottom: 1mm;">Seller</div>
            <div class="bold">{{ data_get($seller, 'legal_name') ?: '—' }}</div>
            <div class="muted xsmall">
                @if(data_get($seller, 'vat_tin'))
                    TIN: {{ data_get($seller, 'vat_tin') }}<br>
                @endif
                @if(data_get($seller, 'cr_number'))
                    CR: {{ data_get($seller, 'cr_number') }}<br>
                @endif
                @if(data_get($seller, 'address_line1')){{ data_get($seller, 'address_line1') }}<br>@endif
                @if(data_get($seller, 'address_line2')){{ data_get($seller, 'address_line2') }}<br>@endif
                @if(data_get($seller, 'city')){{ data_get($seller, 'city') }}@endif
                @if(data_get($seller, 'state')) · {{ data_get($seller, 'state') }}@endif
                @if(data_get($seller, 'country.name')) · {{ data_get($seller, 'country.name') }}@endif
                @if(data_get($seller, 'postal_code'))<br>{{ data_get($seller, 'postal_code') }}@endif
                @if(data_get($seller, 'phone'))<br>{{ data_get($seller, 'phone') }}@endif
                @if(data_get($seller, 'email'))<br>{{ data_get($seller, 'email') }}@endif
            </div>
        </div>
        <div class="box">
            <div class="section-title" style="margin-bottom: 1mm;">Buyer</div>
            <div class="bold">{{ data_get($buyer, 'legal_name') ?: '—' }}</div>
            <div class="muted xsmall">
                @if(data_get($buyer, 'vat_tin'))
                    TIN: {{ data_get($buyer, 'vat_tin') }}<br>
                @endif
                @if(data_get($buyer, 'cr_number'))
                    CR: {{ data_get($buyer, 'cr_number') }}<br>
                @endif
                @if(data_get($buyer, 'address_line1')){{ data_get($buyer, 'address_line1') }}<br>@endif
                @if(data_get($buyer, 'address_line2')){{ data_get($buyer, 'address_line2') }}<br>@endif
                @if(data_get($buyer, 'city')){{ data_get($buyer, 'city') }}@endif
                @if(data_get($buyer, 'state')) · {{ data_get($buyer, 'state') }}@endif
                @if(data_get($buyer, 'country.name')) · {{ data_get($buyer, 'country.name') }}@endif
                @if(data_get($buyer, 'postal_code'))<br>{{ data_get($buyer, 'postal_code') }}@endif
                @if(data_get($buyer, 'phone'))<br>{{ data_get($buyer, 'phone') }}@endif
                @if(data_get($buyer, 'email'))<br>{{ data_get($buyer, 'email') }}@endif
            </div>
        </div>
    @else
        <div class="grid-2">
            <div class="box">
                <div class="section-title" style="margin-bottom: 1mm;">Seller</div>
                <div class="bold">{{ data_get($seller, 'legal_name') ?: '—' }}</div>
                <div class="muted xsmall">
                    @if(data_get($seller, 'vat_tin'))
                        TIN: {{ data_get($seller, 'vat_tin') }}<br>
                    @endif
                    @if(data_get($seller, 'cr_number'))
                        CR: {{ data_get($seller, 'cr_number') }}<br>
                    @endif
                    @if(data_get($seller, 'address_line1')){{ data_get($seller, 'address_line1') }}<br>@endif
                    @if(data_get($seller, 'address_line2')){{ data_get($seller, 'address_line2') }}<br>@endif
                    @if(data_get($seller, 'city')){{ data_get($seller, 'city') }}@endif
                    @if(data_get($seller, 'state')) · {{ data_get($seller, 'state') }}@endif
                    @if(data_get($seller, 'country.name')) · {{ data_get($seller, 'country.name') }}@endif
                    @if(data_get($seller, 'postal_code'))<br>{{ data_get($seller, 'postal_code') }}@endif
                    @if(data_get($seller, 'phone'))<br>{{ data_get($seller, 'phone') }}@endif
                    @if(data_get($seller, 'email'))<br>{{ data_get($seller, 'email') }}@endif
                </div>
            </div>
            <div class="box">
                <div class="section-title" style="margin-bottom: 1mm;">Buyer</div>
                <div class="bold">{{ data_get($buyer, 'legal_name') ?: '—' }}</div>
                <div class="muted xsmall">
                    @if(data_get($buyer, 'vat_tin'))
                        TIN: {{ data_get($buyer, 'vat_tin') }}<br>
                    @endif
                    @if(data_get($buyer, 'cr_number'))
                        CR: {{ data_get($buyer, 'cr_number') }}<br>
                    @endif
                    @if(data_get($buyer, 'address_line1')){{ data_get($buyer, 'address_line1') }}<br>@endif
                    @if(data_get($buyer, 'address_line2')){{ data_get($buyer, 'address_line2') }}<br>@endif
                    @if(data_get($buyer, 'city')){{ data_get($buyer, 'city') }}@endif
                    @if(data_get($buyer, 'state')) · {{ data_get($buyer, 'state') }}@endif
                    @if(data_get($buyer, 'country.name')) · {{ data_get($buyer, 'country.name') }}@endif
                    @if(data_get($buyer, 'postal_code'))<br>{{ data_get($buyer, 'postal_code') }}@endif
                    @if(data_get($buyer, 'phone'))<br>{{ data_get($buyer, 'phone') }}@endif
                    @if(data_get($buyer, 'email'))<br>{{ data_get($buyer, 'email') }}@endif
                </div>
            </div>
        </div>
    @endif

    <hr class="hr">

    <div class="section-title">Items</div>
    @if(!$isNarrow)
        <div class="xsmall bold muted" style="display:flex; gap: 2mm; padding: 1mm 0; border-bottom: 1px solid var(--line);">
            <div style="flex: 1 1 auto;">Description</div>
            <div style="width: 10mm; text-align: right;">Qty</div>
            <div style="width: 18mm; text-align: right;">Amount</div>
        </div>
    @endif
    <div class="items">
        @foreach($lines as $line)
            @php
                $line = (array)$line;
                $qty = (float)data_get($line, 'quantity', 0);
                $unitPrice = (float)data_get($line, 'unit_price', 0);
                $taxAmount = (float)data_get($line, 'tax_amount', 0);
                $totalIncl = (float)data_get($line, 'line_total_incl_tax', 0);
            @endphp
            <div class="item">
                @if($isNarrow)
                    <div class="item-top">
                        <div class="item-name">
                            {{ data_get($line, 'description') ?: '—' }}
                            @if(data_get($line, 'sku'))
                                <div class="muted xsmall">SKU: {{ data_get($line, 'sku') }}</div>
                            @endif
                        </div>
                        <div class="item-meta">{{ $fmt($totalIncl) }}</div>
                    </div>
                    <div class="kv xsmall" style="margin-top: 1mm;">
                        <div class="k">{{ rtrim(rtrim($fmt($qty), '0'), '.') }} × {{ $fmt($unitPrice) }}</div>
                        <div class="v">@if($taxAmount > 0)<span class="muted">Tax:</span> {{ $fmt($taxAmount) }}@endif</div>
                    </div>
                @else
                    <div style="display:flex; gap: 2mm; align-items: flex-start;">
                        <div style="flex: 1 1 auto;">
                            <div class="item-name">{{ data_get($line, 'description') ?: '—' }}</div>
                            <div class="muted xsmall">
                                @if(data_get($line, 'sku'))SKU: {{ data_get($line, 'sku') }} · @endif
                                Unit: {{ $fmt($unitPrice) }}
                                @if($taxAmount > 0) · Tax: {{ $fmt($taxAmount) }}@endif
                            </div>
                        </div>
                        <div style="width: 10mm; text-align:right; font-weight: 700;">{{ rtrim(rtrim($fmt($qty), '0'), '.') }}</div>
                        <div style="width: 18mm; text-align:right; font-weight: 800;">{{ $fmt($totalIncl) }}</div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <hr class="hr">

    <div class="section-title">Summary</div>
    <div class="box">
        <div class="totals">
            <div class="kv">
                <div class="k">Subtotal</div>
                <div class="v">{{ $fmt(data_get($payload, 'subtotal')) }}</div>
            </div>
            @if($discounts->isNotEmpty())
                @foreach($discounts as $d)
                    <div class="kv">
                        <div class="k">Discount ({{ data_get($d, 'name') }})</div>
                        <div class="v">-{{ $fmt(data_get($d, 'amount')) }}</div>
                    </div>
                @endforeach
            @endif

            @if($taxes->isNotEmpty())
                @foreach($taxes as $t)
                    <div class="kv">
                        <div class="k">{{ data_get($t, 'name') }}</div>
                        <div class="v">{{ $fmt(data_get($t, 'amount')) }}</div>
                    </div>
                @endforeach
            @endif
            <hr class="hr" style="margin: 2mm 0;">
            <div class="kv">
                <div class="k bold">Grand total</div>
                <div class="v bold">{{ $fmt(data_get($payload, 'total')) }}</div>
            </div>
            <hr class="hr" style="margin: 2mm 0;">
                <div class="kv">
                    <div class="k">Paid</div>
                    <div class="v">{{ $fmt(data_get($payload, 'paid_amount')) }}</div>
                </div>
            <div class="kv">
                <div class="k">Refunded</div>
                <div class="v">-{{ $fmt(data_get($payload, 'refunded_amount')) }}</div>
            </div>
            <hr class="hr" style="margin: 2mm 0;">
            <div class="kv">
                <div class="k bold">Net paid</div>
                <div class="v bold">{{ $fmt(data_get($payload, 'net_paid')) }}</div>
            </div>
        </div>
    </div>

    @if($allocations->isNotEmpty())
        <hr class="hr">
        <div class="section-title">Payment Summary</div>
        @foreach($allocations as $alloc)
            @php
                $paymentMethod = (string)data_get($alloc, 'payment.method', '');
                $paymentType = strtolower((string)data_get($alloc, 'payment.type', ''));
                $isRefund = str_contains($paymentType, 'refund');
                $transactionId = (string)data_get($alloc, 'payment.transaction_id', '');
            @endphp
            <div class="kv" style="align-items: flex-start;">
                <div class="k">
                    <div class="bold">{{ $paymentMethod }}@if($isRefund) (Refund)@endif</div>
                    @if(!empty($transactionId))
                        <div class="xsmall" style="margin-top: .6mm;">
                            <span class="muted">Transaction ID:</span>
                            <span style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, \"Liberation Mono\", monospace; font-weight: 700; letter-spacing: .3px;">
                                {{ $transactionId }}
                            </span>
                        </div>
                    @endif
                </div>
                <div class="v">{{ $fmt(data_get($alloc, 'amount')) }}</div>
            </div>
        @endforeach
    @endif
@endsection

@section('footer')
    @if(!empty($qrcode))
        <hr class="hr">
        <div class="center">
            <img class="qrcode" src="data:image/png;base64,{{ $qrcode }}" alt="QR Code">
            @if(data_get($payload, 'uuid'))
                <div class="muted xsmall" style="margin-top: 1mm;">{{ data_get($payload, 'uuid') }}</div>
            @endif
        </div>
    @endif
@endsection
