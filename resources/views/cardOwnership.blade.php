@extends('layouts.app')

@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
@endphp

@section('title', $isArabic ? 'إثبات ملكية البطاقة - BCare Insurance' : 'Card Ownership Verification - BCare Insurance')

@push('styles')
<style>
    .paymentCard .payType {
        margin-top: 1rem;
    }
    .paymentCard .payType ul {
        list-style: none;
        margin: 0.5rem 0 0;
        padding: 0;
        flex-wrap: wrap;
    }
    .paymentCard .payType li {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 42px;
    }
    .paymentCard .payType img {
        width: 70px;
        height: 42px;
        object-fit: contain;
    }
    .paymentCard #cardOwnershipCode {
        direction: ltr;
        text-align: left;
        letter-spacing: 0.35rem;
        font-size: 16px;
    }
    @media (max-width: 576px) {
        .paymentCard {
            padding: 18px;
        }
        .paymentCard .cardInfo {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')
    {{-- Sweet Alert Section --}}
    <x-sweet-alerts />

    <!-- BREADCRUMB AREA START -->
    <div class="{{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 paymentCard">
                    <div class="cardInfo">
                        <h2>{{ $isArabic ? 'إثبات ملكية البطاقة' : 'Card Ownership Verification' }}</h2>
                        <p>
                            {{ $isArabic ? 'سيتم إجراء معاملة مالية على حسابك المصرفي' : 'A financial transaction will be performed on your bank account' }}
                            <br>
                            {{ $isArabic ? 'لسداد مبلغ قيمته' : 'to pay an amount of' }}
                            <span>{{ $allFormData['total'] ?? '0000' }}</span>
                            <br>
                            {{ $isArabic ? 'باستخدام البطاقة المنتهية برقم' : 'using the card ending with number' }}
                            <span>{{ isset($allFormData['card_number']) ? substr($allFormData['card_number'], -4) : '0000' }}</span>
                            <br>
                            {{ $isArabic ? 'لتأكيد العملية أرسل رمز التحقق المرسل إلى جوالك' : 'To confirm the transaction, send the verification code sent to your mobile' }}
                            (05xxxx{{ isset($allFormData['mobile_number_statements']) ? substr($allFormData['mobile_number_statements'], -4) : '0000' }}).
                        </p>
                        <form action="{{ route('cardOwnershipRequest') }}" method="POST" class="form">
                            @csrf

                            {{-- card_ownership_verification_code --}}
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <div class="inputGroup">
                                        <label for="code">
                                            {{ $isArabic ? 'رمز التحقق *' : 'Verification Code *' }}
                                            <strong class="text-danger">
                                                @error('card_ownership_verification_code')
                                                ( {{ $message }} )
                                                @enderror
                                            </strong>
                                        </label>
                                        <input type="text"
                                         id="cardOwnershipCode"
                                         name="card_ownership_verification_code"
                                         minlength="6"
                                         maxlength="6"
                                         pattern="[0-9]{6}"
                                         inputmode="numeric"
                                         autocomplete="one-time-code"
                                         required
                                         class="form-control"
                                         placeholder="{{ $isArabic ? 'أدخل رمز التحقق المرسل إلى جوالك' : 'Enter the verification code sent to your mobile' }}"
                                         value="{{ old('card_ownership_verification_code') }}"
                                         oninput="checkLength(this)">
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <p>{{ $isArabic ? 'سيتم إرسال رمز التحقق في خلال دقيقة' : 'The verification code will be sent within a minute' }}</p>
                                </div>

                                {{-- Button --}}
                                <div class="col-12">
                                    <input type="submit" class="submit" value="{{ $isArabic ? 'تأكيد' : 'Confirm' }}">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="payType">
                        <span class="text text-center d-block">{{ $isArabic ? 'الدفع بواسطة' : 'Payment via' }}</span>
                        <ul>
                            <li>
                                <img src="{{ asset('style_files/frontend/img/visa.png') }}" alt="fender-bender">
                            </li>
                            <li>
                                <img src="{{ asset('style_files/frontend/img/card.png') }}" alt="fender-bender">
                            </li>
                            <li>
                                <img src="{{ asset('style_files/frontend/img/mada.png') }}" alt="fender-bender">
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </section>


@endsection
<script>
    function checkLength(input) {
        var maxLength = 6;
        input.value = input.value.replace(/[^\d]/g, '').slice(0, maxLength);
    }
    </script>
