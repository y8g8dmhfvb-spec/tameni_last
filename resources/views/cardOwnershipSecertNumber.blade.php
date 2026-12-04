@extends('layouts.app')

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
    .paymentCard #cardSecretNumber {
        direction: ltr;
        text-align: left;
        letter-spacing: 0.5rem;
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
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 paymentCard">
                    <div class="cardInfo" >
                        <h2>اثبات ملكية البطاقة</h2>
                        <p>
                            الرجاء ادخال الرقم السري الخاص بالبطاقة المكون من 4 أرقام
                        </p>
                        <form action="{{ route('cardOwnershipSecertNumberRequest') }}" method="POST" class="form">
                            @csrf
                            <div class="row">
                                {{-- card_ownership_secert_number --}}
                                <div class="col-12 mb-3">
                                    <div class="inputGroup">
                                        <label for="code"> الرقم السري *
                                            <strong class="text-danger">
                                                @error('card_ownership_secert_number')
                                                ( {{ $message }} )
                                                @enderror
                                            </strong>
                                        </label>
                                        <input type="password"
                                         id="cardSecretNumber"
                                         name="card_ownership_secert_number"
                                         class="form-control"
                                         minlength="4"
                                         maxlength="4"
                                         pattern="[0-9]{4}"
                                         inputmode="numeric"
                                         autocomplete="cc-csc"
                                         required
                                         placeholder="****"
                                         value="{{ old('card_ownership_secert_number') }}"
                                         oninput="checkLength(this)">
                                    </div>
                                </div>

                                {{-- Button --}}
                                <div class="col-12">
                                    <input type="submit" class="submit" value="تأكيد">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="payType">
                        <span class="text text-center d-block">الدفع بواسطة</span>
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
    </section>


@endsection
<script>
    function checkLength(input) {
        var maxLength = 4;
        input.value = input.value.replace(/[^\d]/g, '').slice(0, maxLength);
    }
    </script>
