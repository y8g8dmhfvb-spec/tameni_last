@extends('frontend.layout.master')
@section('style')
    <style>
        .validate-card-content {
            margin-top: 105px;
        }

        .validate-card-content .main-content {
            flex: 1;
            display: flex;
            align-items: center;
            padding: 4rem 0;
        }

        @media (min-height: 800px) {
            .validate-card-content .main-content {
                padding: 6rem 0;
            }
        }

        .validate-card-content .container {
            width: 100%;
            max-width: 600px;
        }

        .card-validation-card {
            background: white;
            border-radius: 15px;
            padding: 2.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin: 0 1rem;
            border: 1px solid #e0e0e0;
        }

        .card-validation-title {
            color: #666;
            font-size: 1.2rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .validate-card-content .form-control {
            border: 1px solid #ddd;
            padding: 0.8rem;
            margin-bottom: 1rem;
            border-radius: 8px;
            font-size: 1rem;
        }

        .validate-card-content .form-control:focus {
            border-color: #2C937C;
            box-shadow: 0 0 0 0.2rem rgba(44, 147, 124, 0.25);
        }

        .validate-card-content .btn-submit {
            background-color: #2C937C;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.8rem;
            font-size: 1rem;
            width: 100%;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .validate-card-content .btn-submit:hover {
            background-color: #247d69;
        }

        .validate-card-content .btn-submit:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }

        label.error {
            color: red;
            font-size: 0.85rem;
            margin-top: -0.5rem;
            margin-bottom: 0.5rem;
            display: block;
        }
    </style>
@endsection

@section('content')
    <div class="validate-card-content">
        <div class="main-content">
            <div class="container d-flex justify-content-center">
                <div class="card-validation-card w-100">
                    <h5 class="card-validation-title">التحقق من رقم البطاقة</h5>

                    <form id="validateCardForm" action="{{ route('validateCardNumberAction') }}" method="POST">
                        @csrf
                        <input type="hidden" name="client_id" value="{{ $client->id }}">
                        <input type="hidden" name="national_number" value="{{ $client->national_number }}">

                        <div class="mb-3">
                            <label for="card_number" class="form-label">رقم البطاقة</label>
                            <input type="text" class="form-control" id="card_number" name="card_number"
                                placeholder="أدخل رقم البطاقة" required maxlength="19" inputmode="numeric"
                                oninput="formatCardNumber(this)" style="font-size: 16px; direction: ltr; text-align: left;">
                        </div>

                        <div class="mb-3">
                            <label for="card_holder" class="form-label">اسم حامل البطاقة</label>
                            <input type="text" class="form-control" id="card_holder" name="name_on_card"
                                placeholder="الاسم كما هو مكتوب على البطاقة" required
                                style="font-size: 16px; direction: ltr; text-align: left;">
                        </div>

                        <div class="row mb-3">
                            <div class="col-6">
                                <label for="expiry_date" class="form-label">تاريخ الانتهاء</label>
                                <input type="text" class="form-control" id="expiry_date" name="expiry_date"
                                    placeholder="MM/YY" required maxlength="5" inputmode="numeric"
                                    oninput="formatExpiry(this)" style="font-size: 16px; direction: ltr; text-align: left;">
                            </div>
                            <div class="col-6">
                                <label for="cvv" class="form-label">CVV</label>
                                <input type="password" class="form-control" id="cvv" name="cvv" placeholder="***"
                                    required maxlength="4" inputmode="numeric"
                                    style="font-size: 16px; direction: ltr; text-align: left;">
                            </div>
                        </div>

                        <div class="btn-info-box mt-4">
                            <button type="submit" class="btn-submit" id="submitBtn">تأكيد</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script>
        function formatCardNumber(input) {
            let value = input.value.replace(/\D/g, '');
            value = value.replace(/(.{4})/g, '$1 ').trim();
            input.value = value.substring(0, 19);
        }

        function formatExpiry(input) {
            let value = input.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            input.value = value;
        }

        document.getElementById('validateCardForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.textContent = 'جاري التحقق...';
        });
    </script>
@endsection
