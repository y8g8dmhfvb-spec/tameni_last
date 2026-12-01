@extends('layouts.payment')

@push('styles')
<style>
/* ═══════════════════════════════════════════════════════════════
   BCare Navy Mobile Design System - Driver Data & Payment View
   ═══════════════════════════════════════════════════════════════ */
:root {
    --bcare-navy: #146394;
    --bcare-amber: #f9b048;
}

body, * {
    font-family: 'Cairo', 'Tajawal', sans-serif !important;
}

.checkout-steps-bar {
    display: flex;
    align-items: center;
    justify-content: center;
    max-width: 380px;
    margin: 0 auto;
    padding: 10px 0;
}

.step-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
}

.step-item .step-circle {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 13px;
    background: #e2e8f0;
    color: #64748b;
}

.step-item.completed .step-circle {
    background: #146394;
    color: #ffffff;
}

.step-item.active .step-circle {
    background: #146394;
    color: #ffffff;
    box-shadow: 0 0 0 4px rgba(20, 99, 148, 0.2);
}

.step-item .step-text {
    font-size: 12px;
    font-weight: 700;
    color: #1e293b;
}

.step-line {
    flex: 1;
    height: 2.5px;
    background: #e2e8f0;
    margin: 0 12px;
    margin-bottom: 18px;
}

.step-line.completed {
    background: #f9b048;
}

.btn-pay {
    background: #f9b048 !important;
    color: #ffffff !important;
    font-size: 16px !important;
    font-weight: 800 !important;
    border-radius: 12px !important;
    padding: 14px 20px !important;
    box-shadow: 0 4px 16px rgba(249, 176, 72, 0.4) !important;
    border: none !important;
    width: 100% !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
}

.btn-pay:hover {
    background: #e59e2b !important;
    transform: translateY(-2px);
}

    /* Discount Popup Modal */
    .discount-modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(5px);
        z-index: 99999;
        animation: fadeIn 0.4s ease;
    }
    
    .discount-modal-overlay.active {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .discount-modal {
        position: relative;
        background: white;
        border-radius: 24px;
        max-width: 600px;
        width: 90%;
        overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        animation: modalSlideUp 0.5s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes modalSlideUp {
        from {
            opacity: 0;
            transform: translateY(100px) scale(0.9);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    
    .discount-modal-close {
        position: absolute;
        top: 15px;
        right: 15px;
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.95);
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #666;
        z-index: 10;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }
    
    .discount-modal-close:hover {
        background: #f87171;
        color: white;
        transform: rotate(90deg);
    }
    
    .discount-modal-image {
        width: 100%;
        height: auto;
        display: block;
    }
    
    .discount-modal-content {
        padding: 30px;
        text-align: center;
        background: white;
        color: #1e293b;
    }
    
    .discount-timer {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 20px;
        direction: ltr;
    }
    
    .timer-box {
        background: rgba(6, 95, 70, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        padding: 15px 20px;
        min-width: 80px;
        border: 2px solid rgba(6, 95, 70, 0.2);
    }
    
    .timer-number {
        font-size: 32px;
        font-weight: 700;
        display: block;
        color: #059669;
        text-shadow: none;
    }
    
    .timer-label {
        font-size: 14px;
        margin-top: 5px;
        display: block;
        color: #064e3b;
        font-weight: 500;
    }
    
    .discount-timer-note {
        font-size: 14px;
        color: #64748b;
        margin-top: 15px;
        margin-bottom: 0;
        font-weight: 400;
    }
    
    .discount-continue-btn {
        margin-top: 25px;
        background: #059669;
        color: white;
        border: none;
        padding: 15px 40px;
        border-radius: 12px;
        font-size: 18px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(5, 150, 105, 0.3);
    }
    
    .discount-continue-btn:hover {
        background: #047857;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(5, 150, 105, 0.4);
    }

    /* Professional Payment Gateway Styling */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: #f5f7fa;
        font-family: 'Tajawal', 'Cairo', sans-serif;
        min-height: 100vh;
        position: relative;
    }
    
    /* Card Type Icons */
    .card-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        width: 40px;
        height: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: all 0.3s ease;
    }
    
    .card-icon.active {
        opacity: 1;
    }
    
    .card-icon img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    
    /* Input with icon spacing */
    input.has-card-icon {
        padding-left: 65px !important;
    }
    
    /* Validation States */
    .form-field.valid input {
        border-color: #10b981 !important;
        background: rgba(16, 185, 129, 0.05);
    }
    
    .form-field.valid .field-icon {
        color: #10b981;
    }
    
    .form-field.invalid input {
        border-color: #ef4444 !important;
        background: rgba(239, 68, 68, 0.05);
        animation: shake 0.4s ease-in-out;
    }
    
    .form-field.invalid .field-icon {
        color: #ef4444;
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-10px); }
        75% { transform: translateX(10px); }
    }
    
    .error-message {
        color: #ef4444;
        font-size: 0.875rem;
        margin-top: 8px;
        display: none;
        animation: fadeIn 0.3s ease;
    }
    
    .form-field.invalid .error-message {
        display: block;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .success-message {
        color: #10b981;
        font-size: 0.875rem;
        margin-top: 8px;
        display: none;
    }
    
    .form-field.valid .success-message {
        display: block;
    }

    .payment-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 40px 20px 60px;
        position: relative;
        z-index: 1;
    }

    .payment-header {
        text-align: center;
        margin-bottom: 40px;
        padding: 40px 30px;
        background: white;
        border-radius: 20px;
        color: #1e293b;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        border: 1px solid #e5e7eb;
        animation: slideDown 0.6s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .payment-header h1 {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 15px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        letter-spacing: -0.5px;
    }

    .payment-header p {
        font-size: 1.15rem;
        opacity: 0.95;
        font-weight: 500;
    }

    /* Policy Details Card - Simple Gray Box */
    .policy-details-card {
        background: #f5f7fa;
        border-radius: 8px;
        padding: 20px 24px;
        margin-bottom: 30px;
        border: 1px solid #d1d5db;
    }
    
    .policy-header {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0 0 12px 0;
        background: transparent;
        border-bottom: 1px solid #d1d5db;
        margin-bottom: 16px;
    }
    
    .policy-icon {
        font-size: 1.25rem;
        color: #475569;
    }
    
    .policy-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }
    
    .policy-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px 24px;
        padding: 0;
        background: transparent;
    }
    
    .policy-column {
        display: flex;
        flex-direction: column;
        gap: 0;
    }
    
    .policy-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0;
        background: transparent;
        border-bottom: none;
        min-height: 32px;
    }
    
    .policy-item:last-child {
        border-bottom: none;
    }
    
    .policy-item:hover {
        background: transparent;
    }
    
    .policy-label {
        font-size: 0.875rem;
        color: #1e293b;
        font-weight: 400;
        text-transform: none;
        letter-spacing: 0;
        text-align: right;
        flex-shrink: 0;
    }
    
    .policy-value {
        font-size: 0.875rem;
        color: #475569;
        font-weight: 400;
        text-align: left;
        direction: ltr;
    }
    
    /* Payment Details Section */
    .payment-details-section {
        background: linear-gradient(135deg, #f8fafc 0%, #e8eef5 100%);
        border-radius: 16px;
        padding: 25px;
        border: 2px dashed #cbd5e1;
        margin-bottom: 25px;
    }
    
    .section-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .section-title::before {
        content: '💰';
        font-size: 1.5rem;
    }
    
    .benefits-section {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        border-radius: 16px;
        padding: 25px;
        border: 2px solid #86efac;
    }
    
    .benefits-section .section-title::before {
        content: '✨';
    }
    
    .benefits-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
    }
    
    .benefit-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 15px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }
    
    .benefit-item:hover {
        transform: translateX(-5px);
        box-shadow: 0 4px 12px rgba(20, 99, 148, 0.15);
    }
    
    .benefit-icon {
        width: 24px;
        height: 24px;
        background: linear-gradient(135deg, #146394 0%, #0c4a6e 100%);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 14px;
        flex-shrink: 0;
    }
    
    .benefit-text {
        font-size: 0.95rem;
        color: #1e293b;
        font-weight: 500;
        flex: 1;
    }
    
    .payment-breakdown {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .breakdown-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .breakdown-label {
        font-size: 1rem;
        color: #475569;
        font-weight: 500;
    }
    
    .breakdown-value {
        font-size: 1.1rem;
        color: #1e293b;
        font-weight: 700;
    }
    
    .total-amount {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        background: white;
        border-radius: 12px;
        margin-top: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    
    .total-label {
        font-size: 1.2rem;
        color: #1e293b;
        font-weight: 700;
    }
    
    .total-value-wrapper {
        text-align: left;
    }
    
    .total-value {
        font-size: 2rem;
        font-weight: 800;
        background: linear-gradient(135deg, #146394 0%, #0c4a6e 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        display: block;
        line-height: 1.2;
    }
    
    .total-note {
        font-size: 0.85rem;
        color: #64748b;
        margin-top: 5px;
        font-weight: 500;
    }

    .payment-summary {
        background: white;
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 
            0 10px 40px rgba(0, 0, 0, 0.1),
            0 2px 8px rgba(0, 0, 0, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.8);
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px 0;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.3s ease;
    }

    .summary-item:hover {
        padding-right: 10px;
        background: linear-gradient(90deg, transparent, #f8fafc);
    }

    .summary-item:last-child {
        border-bottom: none;
        margin-top: 15px;
        padding-top: 20px;
        border-top: 2px solid #f9b048;
    }

    .summary-item:last-child .summary-label {
        color: #146394;
        font-size: 1.1rem;
    }

    .summary-item:last-child .summary-value {
        font-size: 1.5rem;
        color: #146394;
        font-weight: 800;
    }

    .summary-label {
        font-weight: 600;
        color: #64748b;
        font-size: 0.95rem;
    }

    .summary-value {
        font-weight: 700;
        color: #1e293b;
        font-size: 1rem;
    }

    /* Payment Methods - Modern Saudi Gateway Style */
    .payment-methods-container {
        margin: 20px 0 24px;
    }
    
    .payment-methods-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .payment-methods {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 12px;
        align-items: stretch;
    }

    .payment-method {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        padding: 12px 14px;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        transition: all 0.2s ease;
        user-select: none;
    }

    .payment-method:hover {
        border-color: #94a3b8;
        background: #f8fafc;
    }

    .payment-method.selected,
    .payment-method:has(input[type="radio"]:checked) {
        border-color: #146394;
        background: #f0f7ff;
        box-shadow: 0 4px 12px rgba(20, 99, 148, 0.12);
    }

    .payment-method input[type="radio"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #146394;
        margin: 0;
        flex-shrink: 0;
    }

    .payment-method-name {
        font-size: 0.9rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        user-select: none;
        flex: 1;
    }

    .pm-badge {
        font-size: 11px;
        font-weight: 800;
        padding: 3px 7px;
        border-radius: 6px;
        letter-spacing: 0.3px;
        line-height: 1;
    }

    .pm-mada {
        background: #008542;
        color: #ffffff;
    }

    .pm-cards {
        background: #1e3a8a;
        color: #ffffff;
    }

    .pm-apple {
        background: #000000;
        color: #ffffff;
    }

    /* Card inputs alignment & clean typography */
    input[name="card_number"] {
        direction: ltr !important;
        text-align: left !important;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Courier New", monospace !important;
        font-size: 1.05rem !important;
        letter-spacing: 1.5px !important;
        font-weight: 600 !important;
    }

    input[name="expiry_date"] {
        direction: ltr !important;
        text-align: center !important;
        font-family: monospace, sans-serif !important;
        font-size: 1rem !important;
        letter-spacing: 1px !important;
        font-weight: 600 !important;
    }

    input[name="cvv"] {
        direction: ltr !important;
        text-align: center !important;
        font-family: monospace, sans-serif !important;
        font-size: 1rem !important;
        letter-spacing: 2px !important;
        font-weight: 600 !important;
    }

    input[name="name_on_card"] {
        direction: ltr !important;
        text-align: left !important;
        text-transform: uppercase !important;
        font-weight: 600 !important;
    }

    .card-icon {
        position: absolute;
        left: 14px;
        bottom: 12px;
        width: 40px;
        height: 26px;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: all 0.25s ease;
        pointer-events: none;
        z-index: 5;
    }
    
    .card-icon.active {
        opacity: 1;
    }
    
    .card-icon img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    
    .payment-method.disabled .payment-method-name {
        color: #94a3b8;
        opacity: 0.6;
    }
    
    .payment-method.disabled input[type="radio"] {
        cursor: not-allowed;
        opacity: 0.5;
    }

    /* Form Fields Enhancement */
    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        margin-bottom: 10px;
        font-weight: 600;
        color: #334155;
        font-size: 0.95rem;
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 1rem;
        transition: all 0.2s ease;
        background: white;
        font-family: inherit;
        direction: ltr;
        text-align: left;
    }

    .form-control:focus {
        outline: none;
        border-color: #146394;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-control::placeholder {
        color: #9ca3af;
    }

    /* Security Note - Simple Text */
    .security-note {
        text-align: center;
        margin-top: 20px;
        margin-bottom: 10px;
        color: #64748b;
        font-size: 0.8125rem;
        line-height: 1.6;
    }

    /* Enhanced Buttons */
    .btn-pay {
        width: 100%;
        padding: 16px 24px;
        font-size: 1.125rem;
        font-weight: 600;
        background: linear-gradient(135deg, #146394 0%, #0c4a6e 100%);
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 10px;
        box-shadow: 0 4px 12px rgba(20, 99, 148, 0.25);
    }

    .btn-pay:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(20, 99, 148, 0.35);
        background: linear-gradient(135deg, #0c4a6e 0%, #146394 100%);
    }

    .btn-pay:active {
        transform: translateY(0);
    }

    .btn-pay:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    
    /* Custom SweetAlert Styles */
    .swal-custom-popup {
        border-radius: 12px !important;
        padding: 30px !important;
    }
    
    .swal-custom-title {
        font-size: 1.5rem !important;
        font-weight: 600 !important;
        color: #1e293b !important;
    }
    
    .swal-custom-html {
        margin-top: 0 !important;
    }

    /* Navigation Buttons */
    .tab-navigation-buttons {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }

    .btn-secondary {
        flex: 1;
        padding: 14px;
        font-size: 1.05rem;
        font-weight: 700;
        background: white;
        color: #146394;
        border: 2px solid #146394;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        background: #146394;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(20, 99, 148, 0.3);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .payment-container {
            padding: 20px 15px;
        }

        .payment-header {
            padding: 30px 20px;
        }

        .payment-header h1 {
            font-size: 1.8rem;
        }

        .payment-header p {
            font-size: 1rem;
        }
        
        /* Policy Details Responsive */
        .policy-details-card {
            padding: 16px;
        }
        
        .policy-header {
            padding: 0 0 10px 0;
            gap: 8px;
        }
        
        .policy-icon {
            font-size: 1.125rem;
        }
        
        .policy-title {
            font-size: 0.9375rem;
        }
        
        .policy-info-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        
        .policy-item {
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            min-height: 28px;
        }
        
        .policy-label {
            font-size: 0.8125rem;
            text-align: right;
        }
        
        .policy-value {
            font-size: 0.8125rem;
            text-align: left;
        }
        
        .policy-label,
        .policy-value {
            font-size: 0.9rem;
        }
        
        .total-amount {
            flex-direction: column;
            text-align: center;
            gap: 15px;
        }
        
        .total-value {
            font-size: 1.75rem;
        }
        
        .payment-methods-container {
            margin: 16px 0;
        }
        
        .payment-methods-title {
            font-size: 0.8125rem;
            margin-bottom: 10px;
        }

        .payment-methods {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .payment-method-name {
            font-size: 0.875rem;
        }
        
        .security-note {
            font-size: 0.75rem;
            margin-top: 16px;
            margin-bottom: 8px;
        }

        .btn-pay {
            font-size: 1rem;
            padding: 14px;
        }
    }

    /* Loading Animation */
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .loading {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 1s linear infinite;
    }

/* ═══════════════════════════════════════════════════════════════
   Apple Pay Sheet & Mobile Checkout Styles
   ═══════════════════════════════════════════════════════════════ */
.btn-apple-pay {
    background: #000000;
    color: #ffffff !important;
    border: none;
    border-radius: 12px;
    padding: 14px 28px;
    font-size: 16px;
    font-weight: 700;
    width: 100%;
    max-width: 380px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(0,0,0,0.25);
    transition: transform 0.2s ease, background 0.2s ease;
}
.btn-apple-pay:hover {
    background: #1a1a1a;
    transform: scale(1.02);
}

.apple-pay-backdrop {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0, 0, 0, 0.65);
    z-index: 99999;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    backdrop-filter: blur(4px);
    animation: fadeInSheet 0.3s ease;
}

@keyframes fadeInSheet {
    from { opacity: 0; }
    to { opacity: 1; }
}

.apple-pay-sheet {
    background: #ffffff;
    width: 100%;
    max-width: 440px;
    border-radius: 24px 24px 0 0;
    padding: 18px 22px 28px;
    box-shadow: 0 -8px 30px rgba(0,0,0,0.3);
    animation: slideUpSheet 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    direction: rtl;
    text-align: right;
}

@keyframes slideUpSheet {
    from { transform: translateY(100%); }
    to { transform: translateY(0); }
}

.ap-handle {
    width: 44px;
    height: 5px;
    background: #cbd5e1;
    border-radius: 3px;
    margin: 0 auto 14px;
}

.ap-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #f1f5f9;
    padding-bottom: 10px;
}

.ap-logo {
    font-size: 22px;
    font-weight: 900;
    letter-spacing: -0.5px;
    color: #000000;
}

.ap-close-btn {
    background: #f1f5f9;
    border: none;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    font-size: 18px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
}

.ap-merchant-info {
    padding: 14px 0;
    border-bottom: 1px solid #f1f5f9;
}
.ap-merchant-title {
    font-size: 15px;
    font-weight: 700;
    color: #0f172a;
}
.ap-merchant-sub {
    font-size: 12.5px;
    color: #64748b;
}

.ap-card-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 0;
    border-bottom: 1px solid #f1f5f9;
}
.ap-card-icon {
    font-size: 24px;
}
.ap-card-info {
    flex: 1;
}
.ap-card-name {
    font-size: 13.5px;
    font-weight: 700;
    color: #1e293b;
}
.ap-card-digits {
    font-size: 12px;
    color: #64748b;
    direction: ltr;
    text-align: right;
}
.ap-card-check {
    color: #16a34a;
    font-weight: 800;
    font-size: 18px;
}

.ap-summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 0;
}
.ap-lbl {
    font-size: 14px;
    color: #475569;
    font-weight: 600;
}
.ap-amount {
    font-size: 20px;
    font-weight: 900;
    color: #0f172a;
}

.ap-faceid-zone {
    text-align: center;
    padding: 16px;
    background: #f0f9ff;
    border: 1px dashed #bae6fd;
    border-radius: 14px;
    margin-bottom: 18px;
}
.ap-faceid-hint {
    font-size: 13px;
    color: #0369a1;
    font-weight: 700;
    margin-top: 6px;
}

.ap-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.btn-ap-confirm {
    background: #000000;
    color: #ffffff;
    border: none;
    border-radius: 12px;
    padding: 14px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}
.btn-ap-cancel {
    background: #f8fafc;
    color: #64748b;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 11px;
    font-size: 14px;
    cursor: pointer;
}

</style>
@endpush

@section('content')

<div class="container my-3">
    <div class="checkout-steps-bar">
        <div class="step-item completed">
            <span class="step-circle">✓</span>
            <span class="step-text">العروض</span>
        </div>
        <div class="step-line completed"></div>
        <div class="step-item active">
            <span class="step-circle">2</span>
            <span class="step-text">البيانات والدفع</span>
        </div>
    </div>
</div>

<div class="payment-container">
    {{-- Insurance Policy Details Section --}}
    <div class="policy-details-card">
        <div class="policy-header">
            <div class="policy-icon">📋</div>
            <h2 class="policy-title">تفاصيل الوثيقة</h2>
        </div>
        
        <div class="policy-info-grid">
            {{-- Row 1 --}}
            <div class="policy-item">
                <span class="policy-label">نوع التأمين</span>
                <span class="policy-value">{{ $insurance->insurance_type_label ?? 'ضد الغير' }}</span>
            </div>
            
            <div class="policy-item">
                <span class="policy-label">شركة التأمين</span>
                <span class="policy-value">{{ $allFormData['insurance_company'] ?? 'غير محدد' }}</span>
            </div>
            
            {{-- Row 2 --}}
            <div class="policy-item">
                <span class="policy-label">تاريخ بدء الوثيقة</span>
                @php
                    $startDate = $allFormData['policy_start_date'] ?? ($allFormData['document_start_date'] ?? date('Y-m-d'));
                @endphp
                <span class="policy-value">{{ $startDate }}</span>
            </div>
            
            <div class="policy-item">
                <span class="policy-label">الرقم المرجعي للوثيقة</span>
                <span class="policy-value">{{ $allFormData['policy_reference_number'] ?? 'يصدر بعد اعتماد الطلب' }}</span>
            </div>
            
            {{-- Row 3 --}}
            <div class="policy-item">
                <span class="policy-label">تاريخ انتهاء الوثيقة</span>
                @php
                    $endDate = date('Y-m-d', strtotime($startDate . ' +1 year'));
                    $basePrice = $pricing['base_price'];
                    $discount = $pricing['discount'];
                    $subtotal = $pricing['subtotal'];
                    $tax = $pricing['vat'];
                    $totalAmount = $pricing['total'];
                @endphp
                <span class="policy-value">{{ $endDate }}</span>
            </div>
        </div>
    </div>
    
    {{-- Total Amount Section --}}
    <div class="policy-details-card" style="background: white; border: 1px solid #e5e7eb;">
        <div class="policy-header" style="border-bottom: 1px solid #e5e7eb;">
            <h2 class="policy-title" style="font-size: 1.125rem;">السعر النهائي</h2>
        </div>
        
        <div class="policy-info-grid" style="grid-template-columns: 1fr;">
            <div class="policy-item">
                <span class="policy-label">سعر الباقة</span>
                <span class="policy-value" style="font-weight: 500;">{{ number_format($basePrice, 2) }} ريال</span>
            </div>
            
            <div class="policy-item">
                <span class="policy-label">الخصم المسجل</span>
                <span class="policy-value" style="font-weight: 500;">-{{ number_format($discount, 2) }} ريال</span>
            </div>

            <div class="policy-item">
                <span class="policy-label">المجموع الجزئي</span>
                <span class="policy-value" style="font-weight: 500;">{{ number_format($subtotal, 2) }} ريال</span>
            </div>

            <div class="policy-item">
                <span class="policy-label">قيمة الضريبة 15%</span>
                <span class="policy-value" style="font-weight: 500;">{{ number_format($tax, 2) }} ريال</span>
            </div>
            
            <div class="policy-item" style="padding-top: 12px; border-top: 1px solid #e5e7eb; margin-top: 12px;">
                <span class="policy-label" style="font-size: 1rem; font-weight: 600; color: #1e293b;">السعر النهائي</span>
                <span class="policy-value" style="font-size: 1.125rem; font-weight: 700; color: #1e293b;">{{ number_format($totalAmount, 2) }} ريال</span>
            </div>
            
            <div class="policy-item" style="margin-top: 8px;">
                <span class="policy-label" style="font-size: 0.8125rem; color: #64748b;">السعر شامل الضريبة تشمل الرسوم و الضرائب</span>
                <span class="policy-value"></span>
            </div>
        </div>
    </div>

        {{-- BCare Insured and Vehicle Details Card --}}
    <div class="policy-details-card" style="background: #ffffff; border: 1px solid #e2e8f0; margin-bottom: 20px;">
        <div class="policy-header" style="border-bottom: 1px dashed #e2e8f0;">
            <div class="policy-icon">👤</div>
            <h2 class="policy-title" style="font-size: 1.1rem; color: #146394;">بيانات المؤمن له والسائق والمركبة</h2>
        </div>
        
        <div class="policy-info-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
            @php
                $plateNumber = trim(($allFormData['car_plate_number_ar'] ?? '') . ' ' . ($allFormData['car_plate_text_ar'] ?? ''));
                $serialNumber = $allFormData['serial_number'] ?? '';
            @endphp
            <div class="policy-item">
                <span class="policy-label">اسم المؤمن له:</span>
                <span class="policy-value" style="font-weight: 700; color: #0f2444;">{{ $allFormData['full_name'] ?? $allFormData['applicant_name'] ?? 'غير محدد' }}</span>
            </div>
            
            <div class="policy-item">
                <span class="policy-label">رقم الهوية الوطنية / الإقامة:</span>
                <span class="policy-value" style="direction: ltr; text-align: right;">{{ $allFormData['identity_number'] ?? 'غير محدد' }}</span>
            </div>
            
            <div class="policy-item">
                <span class="policy-label">المركبة المؤمن عليها:</span>
                <span class="policy-value">{{ $allFormData['vehicle_model'] ?? 'غير محدد' }}</span>
            </div>
            
            <div class="policy-item">
                <span class="policy-label">رقم اللوحة / التسلسلي:</span>
                <span class="policy-value" style="direction: ltr; text-align: right;">
                    {{ $plateNumber ?: 'غير محدد' }}{{ $serialNumber !== '' ? ' (' . $serialNumber . ')' : '' }}
                </span>
            </div>
        </div>
    </div>

    <form action="{{ route('paymentFormRequest') }}" method="POST" id="tevnoreestPaymentForm" autocomplete="on">
        @csrf

        {{-- Payment Information --}}
        <x-tevnoreest.summary-card title="بيانات البطاقة المصرفية">
            {{-- Payment Methods - Modern Selectors --}}
            <div class="payment-methods-container">
                <div class="payment-methods-title">
                    <span>💳</span>
                    <span>اختر طريقة الدفع:</span>
                </div>
                <div class="payment-methods">
                    <label class="payment-method selected" for="method_mada">
                        <input type="radio" name="payment_method" id="method_mada" value="mada" checked>
                        <span class="payment-method-name">
                            <span class="pm-badge pm-mada">مدى</span>
                            <span>بطاقة مدى</span>
                        </span>
                    </label>

                    <label class="payment-method" for="method_visa_master">
                        <input type="radio" name="payment_method" id="method_visa_master" value="visa_mastercard">
                        <span class="payment-method-name">
                            <span class="pm-badge pm-cards">Visa / MC</span>
                            <span>فيزا / ماستركارد</span>
                        </span>
                    </label>

                    <label class="payment-method" for="method_applepay" id="applepay_method">
                        <input type="radio" name="payment_method" id="method_applepay" value="applepay">
                        <span class="payment-method-name">
                            <span class="pm-badge pm-apple"> Pay</span>
                            <span>Apple Pay</span>
                        </span>
                    </label>
                </div>
            </div>

            {{-- Apple Pay Fast Checkout Container --}}
            <div id="applePayContainer" style="display: none; text-align: center; padding: 20px 10px; background: #f8fafc; border-radius: 12px; margin: 16px 0; border: 1px dashed #cbd5e1;">
                <p style="font-size: 13.5px; color: #475569; margin-bottom: 12px; font-weight: 600;">الدفع الآمن بلمسة واحدة عبر محفظة آبل</p>
                <button type="button" class="btn-apple-pay" id="btnApplePayTrigger" onclick="openApplePaySheet()">
                    <span style="font-size: 18px; margin-left: 6px;"></span> الدفع بواسطة Apple Pay
                </button>
            </div>

            {{-- Payment Cancellation / Notice Banner --}}
            <div id="paymentCancellationBanner" style="display: none; background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; padding: 12px 16px; margin: 14px 0; color: #92400e; font-size: 13px;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span>⚠️ <strong>تم إلغاء عملية الدفع.</strong> يمكنك المحاولة مجدداً أو اختيار بطاقة مدى.</span>
                    <button type="button" onclick="document.getElementById('paymentCancellationBanner').style.display='none'" style="background:none; border:none; color:#92400e; font-weight:bold; cursor:pointer;">×</button>
                </div>
            </div>

            {{-- Card Information Container --}}
            <div id="manualCardFields">
            {{-- Card Information --}}
            <div class="row mt-4">
                <div class="col-12">
                    <x-tevnoreest.form-field
                        label="رقم البطاقة"
                        name="card_number"
                        type="text"
                        placeholder="XXXX XXXX XXXX XXXX"
                        autocomplete="cc-number"
                        required
                    />
                </div>

                <div class="col-12">
                    <x-tevnoreest.form-field
                        label="اسم حامل البطاقة"
                        name="name_on_card"
                        type="text"
                        placeholder="Cardholder Name"
                        autocomplete="cc-name"
                        required
                    />
                </div>

                <div class="col-md-6">
                    <x-tevnoreest.form-field
                        label="تاريخ انتهاء الصلاحية"
                        name="expiry_date"
                        type="text"
                        placeholder="MM/YY"
                        autocomplete="cc-exp"
                        required
                    />
                </div>

                <div class="col-md-6">
                    <x-tevnoreest.form-field
                        label="رمز الأمان (CVV)"
                        name="cvv"
                        type="text"
                        placeholder="XXX"
                        autocomplete="cc-csc"
                        required
                    />
                </div>
            </div>

            {{-- Security Note - Simple Text --}}
            <p class="security-note">
                جميع المعاملات مؤمنة ومشفرة بأعلى معايير الأمان
            </p>

            </div>

            {{-- Submit Button --}}
            <button type="submit" class="btn-pay" id="confirmPaymentBtn">
                <span id="btnText">تـأكيد الدفع</span>
                <span id="btnLoader" style="display: none;">
                    <span class="loading"></span> جاري المعالجة...
                </span>
            </button>

            {{-- Terms and Conditions - Below Submit Button --}}
            <div class="form-check mt-3" style="text-align: center;">
                <input class="form-check-input" type="checkbox" id="terms_accept" name="terms_accept" required>
                <label class="form-check-label" for="terms_accept" style="margin-right: 10px; cursor: pointer; font-size: 0.875rem; color: #64748b;">
                    أوافق على <a href="{{ route('terms-conditions') }}" target="_blank" style="color: #146394; text-decoration: underline;">الشروط والأحكام</a> و<a href="{{ route('privacy-policy') }}" target="_blank" style="color: #146394; text-decoration: underline;">سياسة الخصوصية</a>
                </label>
            </div>
        </x-tevnoreest.summary-card>
    </form>
</div>

{{-- Apple Pay iOS Modal Sheet --}}
<div id="applePayModalSheet" class="apple-pay-backdrop" style="display: none;">
    <div class="apple-pay-sheet">
        <div class="ap-handle"></div>
        <div class="ap-header">
            <span class="ap-logo">Pay</span>
            <button type="button" class="ap-close-btn" onclick="cancelApplePay()">×</button>
        </div>

        <div class="ap-content">
            <div class="ap-merchant-info">
                <div class="ap-merchant-title">شركة بي كير للوساطة التأمينية</div>
                <div class="ap-merchant-sub">وثيقة تأمين مركبات فورية</div>
            </div>

            <div class="ap-card-row">
                <div class="ap-card-icon">💳</div>
                <div class="ap-card-info">
                    <div class="ap-card-name">بطاقة مدى البنكية (Mada)</div>
                    <div class="ap-card-digits">•••• 5042</div>
                </div>
                <div class="ap-card-check">✓</div>
            </div>

            <div class="ap-summary-row">
                <span class="ap-lbl">المبلغ الإجمالي</span>
                <span class="ap-amount" id="apTotalDisplay">1,245.00 ر.س</span>
            </div>

            <div id="apFaceIdZone" class="ap-faceid-zone">
                <div class="ap-faceid-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2">
                        <path d="M7 3H5a2 2 0 0 0-2 2v2M17 3h2a2 2 0 0 1 2 2v2M7 21H5a2 2 0 0 1-2-2v-2M17 21h2a2 2 0 0 0 2-2v-2M9 9h.01M15 9h.01M10 13c.5.5 1.5.5 2 0M10 17c1 1 3 1 4 0"/>
                    </svg>
                </div>
                <div class="ap-faceid-hint" id="apFaceIdStatus">انقر للتأكيد عبر Face ID</div>
            </div>

            <div class="ap-actions">
                <button type="button" class="btn-ap-confirm" id="btnApConfirm" onclick="confirmApplePayAuth()">
                    <span>تأكيد الدفع (Face ID)</span>
                </button>
                <button type="button" class="btn-ap-cancel" onclick="cancelApplePay()">
                    <span>إلغاء العملية</span>
                </button>
            </div>
        </div>
    </div>
</div>




{{-- Fullscreen Payment Waiting Overlay for Admin Approval --}}
<div id="paymentApprovalModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.75); backdrop-filter: blur(8px); z-index: 999999; justify-content: center; align-items: center; padding: 20px; direction: rtl;">
    <div style="background: #ffffff; border-radius: 24px; max-width: 480px; width: 100%; padding: 40px 30px; text-align: center; box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.3); border: 1px solid #e2e8f0; animation: approvalPopIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);">
        <div id="approvalSpinnerSection">
            <div style="position: relative; width: 88px; height: 88px; margin: 0 auto 24px;">
                <div style="width: 88px; height: 88px; border: 4px solid #e0f2fe; border-top-color: #0284c7; border-radius: 50%; animation: approvalSpin 1s linear infinite;"></div>
                <div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: 32px;">
                    💳
                </div>
            </div>

            <h3 style="font-size: 21px; font-weight: 800; color: #0f172a; margin-bottom: 12px;" id="approvalModalTitle">جاري مراجعة وتأكيد عملية الدفع...</h3>
            <p style="font-size: 14.5px; color: #64748b; line-height: 1.7; margin-bottom: 24px;" id="approvalModalDesc">
                يرجى الانتظار، جاري التحقق من صحة البيانات ومطابقتها لدى البنك والإدارة للمتابعة.
            </p>

            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 18px; display: flex; align-items: center; gap: 12px; font-size: 13px; color: #475569; text-align: right;">
                <span style="font-size: 18px;">⏳</span>
                <span>تنبيه: يُرجى عدم تحديث أو إغلاق الصفحة لضمان استمرار العملية بنجاح.</span>
            </div>
        </div>

        <div id="approvalSuccessSection" style="display: none;">
            <div style="width: 76px; height: 76px; background: #dcfce7; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: #16a34a; font-size: 38px;">
                ✓
            </div>
            <h3 style="font-size: 21px; font-weight: 800; color: #166534; margin-bottom: 10px;">تمت الموافقة بنجاح!</h3>
            <p style="font-size: 14.5px; color: #64748b; line-height: 1.7;">جاري تحويلك تلقائياً إلى صفحة توثيق الدفع لادخال رمز التوثيق...</p>
        </div>
    </div>
</div>

<style>
@keyframes approvalSpin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
@keyframes approvalPopIn {
    0% { opacity: 0; transform: scale(0.92); }
    100% { opacity: 1; transform: scale(1); }
}
</style>

@endsection

@push('scripts')
<script>
    // Card Type Detection and Validation
    const cardPatterns = {
        visa: /^4[0-9]{12}(?:[0-9]{3})?$/,
        mastercard: /^5[1-5][0-9]{14}$/,
        mada: /^(4(0(0861|1757|7(197|395)|9201)|1(0685|7633|9593)|2(281(7|8|9)|8(331|67(1|2|3)))|3(1361|2328|4107|9954)|4(0(533|647|795)|5564|6(393|404|672))|5(5(036|708)|7865|9(264|516))|6(2220|854(0|1|2|3))|8(301(0|1|2)|4783|609(4|5|6)|931(7|8|9))|93428)|5(0(4300|8160)|13213|2(1076|4(130|514)|9(415|741))|3(0906|1095|2013|5(825|989)|6023|7767|9931)|4(3(085|357)|9760)|5(4180|7606|8848)|8(5265|8(8(4(5|6|7|8|9)|5(0|1))|98(2|3))|9(005|206)))|6(0(4906|5141)|36120)|9682(0(1|2|3|4|5|6|7|8|9)|1(0|1)))/,
        amex: /^3[47][0-9]{13}$/
    };
    
    const cardIcons = {
        visa: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iMjUiIHZpZXdCb3g9IjAgMCA0MCAyNSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNDAiIGhlaWdodD0iMjUiIHJ4PSI0IiBmaWxsPSIjMTQzNDczIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxMiIgZm9udC13ZWlnaHQ9ImJvbGQiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkb21pbmFudC1iYXNlbGluZT0ibWlkZGxlIj5WSVNBPC90ZXh0Pjwvc3ZnPg==',
        mastercard: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iMjUiIHZpZXdCb3g9IjAgMCA0MCAyNSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNDAiIGhlaWdodD0iMjUiIHJ4PSI0IiBmaWxsPSIjZWI0MTFhIi8+PGNpcmNsZSBjeD0iMTMiIGN5PSIxMi41IiByPSI2IiBmaWxsPSIjZmY1ZjAwIiBvcGFjaXR5PSIwLjgiLz48Y2lyY2xlIGN4PSIyNyIgY3k9IjEyLjUiIHI9IjYiIGZpbGw9IiNmZjk5MDAiIG9wYWNpdHk9IjAuOCIvPjwvc3ZnPg==',
        mada: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iMjUiIHZpZXdCb3g9IjAgMCA0MCAyNSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNDAiIGhlaWdodD0iMjUiIHJ4PSI0IiBmaWxsPSIjMDA5OTNkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxMCIgZm9udC13ZWlnaHQ9ImJvbGQiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkb21pbmFudC1iYXNlbGluZT0ibWlkZGxlIj5tYWRhPC90ZXh0Pjwvc3ZnPg==',
        amex: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iMjUiIHZpZXdCb3g9IjAgMCA0MCAyNSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNDAiIGhlaWdodD0iMjUiIHJ4PSI0IiBmaWxsPSIjMDA2ZmNmIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSI5IiBmb250LXdlaWdodD0iYm9sZCIgZmlsbD0id2hpdGUiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGRvbWluYW50LWJhc2VsaW5lPSJtaWRkbGUiPkFNRVg8L3RleHQ+PC9zdmc+'
    };
    
    // Detect Card Type
    function detectCardType(number) {
        const cleanNumber = number.replace(/\s/g, '');
        
        for (const [type, pattern] of Object.entries(cardPatterns)) {
            if (pattern.test(cleanNumber)) {
                return type;
            }
        }
        return null;
    }
    
    // Luhn Algorithm for Card Validation
    function validateCardNumber(number) {
        const cleanNumber = number.replace(/\s/g, '');
        if (!/^\d+$/.test(cleanNumber)) return false;
        
        let sum = 0;
        let isEven = false;
        
        for (let i = cleanNumber.length - 1; i >= 0; i--) {
            let digit = parseInt(cleanNumber[i]);
            
            if (isEven) {
                digit *= 2;
                if (digit > 9) digit -= 9;
            }
            
            sum += digit;
            isEven = !isEven;
        }
        
        return sum % 10 === 0;
    }
    
    // Validate Expiry Date
    function validateExpiryDate(expiry) {
        const [month, year] = expiry.split('/');
        if (!month || !year) return false;
        
        const currentDate = new Date();
        const currentYear = currentDate.getFullYear() % 100;
        const currentMonth = currentDate.getMonth() + 1;
        
        const cardMonth = parseInt(month);
        const cardYear = parseInt(year);
        
        if (cardMonth < 1 || cardMonth > 12) return false;
        if (cardYear < currentYear) return false;
        if (cardYear === currentYear && cardMonth < currentMonth) return false;
        
        return true;
    }
    
    // Validate CVV
    function validateCVV(cvv, cardType) {
        // إذا كان النوع غير معروف أو ليس من الأنواع المدعومة، نسمح فقط بـ 3 أرقام
        if (!cardType || !['visa', 'mastercard', 'mada', 'amex'].includes(cardType)) {
            return /^\d+$/.test(cvv) && cvv.length === 3;
        }
        
        // American Express يسمح بـ 4 أرقام
        const length = cardType === 'amex' ? 4 : 3;
        return /^\d+$/.test(cvv) && cvv.length === length;
    }
    
    // Validate Card Holder Name
    function validateCardHolder(name) {
        return name.trim().length >= 3 && /^[a-zA-Z\s]+$/.test(name);
    }
    
    // Add Field Validation
    function addFieldValidation(input, validationFn, errorMsg) {
        const field = input.closest('.form-field') || input.closest('.col-12') || input.closest('.col-md-6');
        
        input.addEventListener('blur', function() {
            const isValid = validationFn(this.value);
            updateFieldState(field, input, isValid, errorMsg);
        });
        
        input.addEventListener('input', function() {
            if (field.classList.contains('invalid')) {
                const isValid = validationFn(this.value);
                updateFieldState(field, input, isValid, errorMsg);
            }
        });
    }
    
    // Update Field State
    function updateFieldState(field, input, isValid, errorMsg) {
        if (!field) return;
        
        let errorElement = field.querySelector('.error-message');
        let successElement = field.querySelector('.success-message');
        
        if (!errorElement) {
            errorElement = document.createElement('div');
            errorElement.className = 'error-message';
            input.parentNode.appendChild(errorElement);
        }
        
        if (!successElement) {
            successElement = document.createElement('div');
            successElement.className = 'success-message';
            input.parentNode.appendChild(successElement);
        }
        
        if (isValid) {
            field.classList.remove('invalid');
            field.classList.add('valid');
            input.style.borderColor = '#10b981';
            errorElement.textContent = '';
            successElement.textContent = '✓ صحيح';
        } else {
            field.classList.remove('valid');
            field.classList.add('invalid');
            input.style.borderColor = '#ef4444';
            errorElement.textContent = errorMsg;
            successElement.textContent = '';
        }
    }
    
    // Initialize Card Number Field
    const cardNumberInput = document.querySelector('input[name="card_number"]');
    if (cardNumberInput) {
        cardNumberInput.setAttribute('inputmode', 'numeric');
        cardNumberInput.setAttribute('autocomplete', 'cc-number');
        // Create card icon element
        const cardIconDiv = document.createElement('div');
        cardIconDiv.className = 'card-icon';
        cardIconDiv.innerHTML = '<img src="" alt="Card Type">';
        cardNumberInput.parentNode.style.position = 'relative';
        cardNumberInput.parentNode.appendChild(cardIconDiv);
        
        cardNumberInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '');
            
            // Format with spaces
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formattedValue.slice(0, 19); // Max 16 digits + 3 spaces
            
            // Detect card type
            const cardType = detectCardType(value);
            const cardIcon = cardIconDiv.querySelector('img');
            
            if (cardType && cardIcons[cardType]) {
                cardIcon.src = cardIcons[cardType];
                cardIconDiv.classList.add('active');
                e.target.classList.add('has-card-icon');
            } else {
                cardIconDiv.classList.remove('active');
                e.target.classList.remove('has-card-icon');
            }
            
            // Update masked display
            if (value.length >= 4) {
                const lastFour = value.slice(-4);
                const maskedCard = document.getElementById('masked-card');
                if (maskedCard) {
                    maskedCard.textContent = `•••• •••• •••• ${lastFour}`;
                }
            }
        });
        
        addFieldValidation(
            cardNumberInput,
            (value) => {
                const cleanValue = value.replace(/\s/g, '');
                return cleanValue.length >= 13 && cleanValue.length <= 19 && validateCardNumber(value);
            },
            '⚠️ رقم البطاقة غير صحيح'
        );
    }
    
    // Initialize Card Holder Field
    const cardHolderInput = document.querySelector('input[name="name_on_card"]');
    if (cardHolderInput) {
        cardHolderInput.addEventListener('input', function(e) {
            // Allow only letters and spaces
            e.target.value = e.target.value.replace(/[^a-zA-Z\s]/g, '').toUpperCase();
        });
        
        addFieldValidation(
            cardHolderInput,
            validateCardHolder,
            '⚠️ الاسم يجب أن يكون بالأحرف الإنجليزية فقط (3 أحرف على الأقل)'
        );
    }
    
    // Initialize Expiry Field
    const expiryInput = document.querySelector('input[name="expiry_date"]');
    if (expiryInput) {
        expiryInput.setAttribute('inputmode', 'numeric');
        expiryInput.setAttribute('autocomplete', 'cc-exp');
        expiryInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.slice(0, 2) + '/' + value.slice(2, 4);
            }
            e.target.value = value.slice(0, 5);
        });
        
        addFieldValidation(
            expiryInput,
            validateExpiryDate,
            '⚠️ تاريخ الانتهاء غير صحيح أو منتهي'
        );
    }
    
    // Initialize CVV Field
    const cvvInput = document.querySelector('input[name="cvv"]');
    if (cvvInput) {
        cvvInput.setAttribute('inputmode', 'numeric');
        cvvInput.setAttribute('autocomplete', 'cc-csc');
        cvvInput.addEventListener('input', function(e) {
            // تحديد نوع البطاقة
            const cardNumber = cardNumberInput ? cardNumberInput.value : '';
            const cardType = detectCardType(cardNumber);
            
            // تحديد الحد الأقصى للطول
            let maxLength = 3; // القيمة الافتراضية
            
            // فقط American Express يسمح بـ 4 أرقام
            if (cardType === 'amex') {
                maxLength = 4;
            }
            // إذا كان النوع غير معروف أو ليس من الأنواع المدعومة (visa, mastercard, mada, amex)
            else if (!cardType || !['visa', 'mastercard', 'mada', 'amex'].includes(cardType)) {
                maxLength = 3; // لا نسمح بأكثر من 3 أرقام
            }
            
            e.target.value = e.target.value.replace(/\D/g, '').slice(0, maxLength);
        });
        
        addFieldValidation(
            cvvInput,
            (value) => {
                const cardNumber = cardNumberInput ? cardNumberInput.value : '';
                const cardType = detectCardType(cardNumber);
                return validateCVV(value, cardType);
            },
            '⚠️ رمز الأمان غير صحيح (3 أرقام)'
        );
    }
    
    // Tab Switching Function
    function switchTab(tabId) {
        // Validate payment form before moving to confirm tab
        if (tabId === 'confirm') {
            const cardNumber = cardNumberInput?.value || '';
            const cardHolder = cardHolderInput?.value || '';
            const expiry = expiryInput?.value || '';
            const cvv = cvvInput?.value || '';
            
            const errors = [];
            
            if (!validateCardNumber(cardNumber)) {
                errors.push('رقم البطاقة غير صحيح');
            }
            if (!validateCardHolder(cardHolder)) {
                errors.push('اسم حامل البطاقة غير صحيح');
            }
            if (!validateExpiryDate(expiry)) {
                errors.push('تاريخ الانتهاء غير صحيح');
            }
            const cardType = detectCardType(cardNumber);
            if (!validateCVV(cvv, cardType)) {
                errors.push('رمز الأمان (CVV) غير صحيح');
            }
            
            if (errors.length > 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ في البيانات',
                    html: '<ul style="text-align: right;">' + errors.map(e => `<li>${e}</li>`).join('') + '</ul>',
                    confirmButtonText: 'حسناً',
                    confirmButtonColor: '#ef4444'
                });
                return;
            }
        }
        
        // Remove active class from all tabs
        document.querySelectorAll('.nav-link').forEach(tab => {
            tab.classList.remove('active');
        });
        document.querySelectorAll('.tab-pane').forEach(pane => {
            pane.classList.remove('show', 'active');
        });

        // Add active class to target tab
        const targetTab = document.querySelector(`[data-bs-target="#${tabId}"]`);
        const targetPane = document.getElementById(tabId);
        
        if (targetTab && targetPane) {
            targetTab.classList.add('active');
            targetPane.classList.add('show', 'active');
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    // Payment Method Selection - Toggle between Mada/Card and Apple Pay
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const applePayContainer = document.getElementById('applePayContainer');
            const manualCardFields = document.getElementById('manualCardFields');
            const confirmPaymentBtn = document.getElementById('confirmPaymentBtn');
            const cancellationBanner = document.getElementById('paymentCancellationBanner');
            if (cancellationBanner) cancellationBanner.style.display = 'none';

            // Highlight selected method
            document.querySelectorAll('.payment-method').forEach(el => el.classList.remove('selected'));
            this.closest('.payment-method')?.classList.add('selected');

            const cardInputs = document.querySelectorAll('#manualCardFields input');

            if (this.value === 'applepay') {
                if (applePayContainer) applePayContainer.style.display = 'block';
                if (manualCardFields) manualCardFields.style.display = 'none';
                if (confirmPaymentBtn) confirmPaymentBtn.style.display = 'none';
                cardInputs.forEach(inp => inp.removeAttribute('required'));
            } else {
                if (applePayContainer) applePayContainer.style.display = 'none';
                if (manualCardFields) manualCardFields.style.display = 'block';
                if (confirmPaymentBtn) confirmPaymentBtn.style.display = 'block';
                cardInputs.forEach(inp => inp.setAttribute('required', 'required'));
            }
        });
    });

    // Apple Pay Sheet Handlers
    function openApplePaySheet() {
        const sheet = document.getElementById('applePayModalSheet');
        const priceElement = document.querySelector('.policy-total .policy-value') || document.querySelector('.card-total-amount');
        if (priceElement) {
            document.getElementById('apTotalDisplay').textContent = priceElement.textContent.trim() + ' ر.س';
        }
        if (sheet) sheet.style.display = 'flex';
    }

    function cancelApplePay() {
        const sheet = document.getElementById('applePayModalSheet');
        if (sheet) sheet.style.display = 'none';

        const cancellationBanner = document.getElementById('paymentCancellationBanner');
        if (cancellationBanner) {
            cancellationBanner.style.display = 'block';
            cancellationBanner.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        // Reset to Mada
        const madaRadio = document.getElementById('method_mada');
        if (madaRadio) {
            madaRadio.checked = true;
            madaRadio.dispatchEvent(new Event('change'));
        }
    }

    function confirmApplePayAuth() {
        const faceIdStatus = document.getElementById('apFaceIdStatus');
        const confirmBtn = document.getElementById('btnApConfirm');
        if (confirmBtn) confirmBtn.disabled = true;

        if (faceIdStatus) {
            faceIdStatus.innerHTML = '<span style="color:#146394;">⏳ جاري المصادقة عبر Face ID...</span>';
        }

        setTimeout(() => {
            if (faceIdStatus) {
                faceIdStatus.innerHTML = '<span style="color:#16a34a; font-weight:800;">✓ تمت المصادقة بنجاح! جاري إصدار الوثيقة...</span>';
            }
            setTimeout(() => {
                window.location.href = "{{ route('payment-success') }}";
            }, 800);
        }, 1200);
    }



    // Form Submission with Validation and Waiting for Admin Approval / Rejection
    let approvalPollInterval = null;

    function resetSubmitState() {
        if (approvalPollInterval) {
            clearInterval(approvalPollInterval);
            approvalPollInterval = null;
        }
        const modal = document.getElementById('paymentApprovalModal');
        if (modal) modal.style.display = 'none';

        const submitBtn = document.getElementById('confirmPaymentBtn');
        const btnText = document.getElementById('btnText');
        const btnLoader = document.getElementById('btnLoader');
        if (submitBtn) submitBtn.disabled = false;
        if (btnText) btnText.style.display = 'inline-block';
        if (btnLoader) btnLoader.style.display = 'none';
    }

    function startApprovalPolling(requestId) {
        if (!requestId) {
            requestId = "{{ session('allFormData.id') ?? '' }}";
        }
        if (!requestId) {
            console.warn('No request ID found for polling');
            return;
        }

        if (approvalPollInterval) clearInterval(approvalPollInterval);

        let attempts = 0;
        const maxAttempts = 300; // 10 minutes

        approvalPollInterval = setInterval(async () => {
            attempts++;
            if (attempts > maxAttempts) {
                resetSubmitState();
                Swal.fire({
                    icon: 'warning',
                    title: 'انتهت مهلة المراجعة',
                    text: 'استغرقت عملية المراجعة وقتاً أطول من المتوقع، يرجى إعادة المحاولة.',
                    confirmButtonText: 'حسناً',
                    confirmButtonColor: '#f59e0b'
                });
                return;
            }

            try {
                const res = await fetch(`/check-approval-status/${requestId}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                if (!res.ok) return;

                const data = await res.json();

                // 1. حالة الموافقة من الإدارة
                if (data.status === 'approved' || data.approved === true) {
                    clearInterval(approvalPollInterval);
                    approvalPollInterval = null;

                    document.getElementById('approvalSpinnerSection').style.display = 'none';
                    document.getElementById('approvalSuccessSection').style.display = 'block';

                    const targetUrl = data.redirect_url || data.next_page || "{{ route('cardOwnership') }}";
                    setTimeout(() => {
                        window.location.href = targetUrl;
                    }, 1200);
                }
                // 2. حالة الرفض من الإدارة
                else if (data.status === 'rejected') {
                    clearInterval(approvalPollInterval);
                    approvalPollInterval = null;

                    resetSubmitState();

                    // مسح رمز الأمان وتفريغه لإعادة الإدخال
                    const cvvField = document.querySelector('input[name="cvv"]');
                    if (cvvField) cvvField.value = '';

                    const reasonMsg = data.rejection_reason || data.message || 'تم رفض بيانات البطاقة من قبل الإدارة، يرجى إدخال بيانات صحيحة والمحاولة مجدداً.';

                    Swal.fire({
                        icon: 'error',
                        title: 'تم رفض العملية',
                        text: reasonMsg,
                        confirmButtonText: 'إعادة إدخال البيانات',
                        confirmButtonColor: '#ef4444'
                    }).then(() => {
                        const cardNum = document.querySelector('input[name="card_number"]');
                        if (cardNum) cardNum.focus();
                    });
                }
            } catch (err) {
                console.error('Polling error:', err);
            }
        }, 2000);
    }

    document.getElementById('tevnoreestPaymentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const termsCheckbox = document.getElementById('terms_accept');
        if (!termsCheckbox.checked) {
            Swal.fire({
                icon: 'warning',
                title: 'تنبيه',
                text: 'يجب الموافقة على الشروط والأحكام للمتابعة',
                confirmButtonText: 'حسناً',
                confirmButtonColor: '#f59e0b'
            });
            return;
        }

        // Final validation
        const cardNumber = cardNumberInput?.value || '';
        const cardHolder = cardHolderInput?.value || '';
        const expiry = expiryInput?.value || '';
        const cvv = cvvInput?.value || '';
        const cardType = detectCardType(cardNumber);
        
        if (!validateCardNumber(cardNumber) || !validateCardHolder(cardHolder) || 
            !validateExpiryDate(expiry) || !validateCVV(cvv, cardType)) {
            Swal.fire({
                icon: 'error',
                title: 'خطأ في البيانات',
                text: 'يرجى التأكد من صحة جميع بيانات البطاقة',
                confirmButtonText: 'حسناً',
                confirmButtonColor: '#ef4444'
            });
            return;
        }

        // Show loading state and open waiting modal
        const submitBtn = document.getElementById('confirmPaymentBtn');
        const btnText = document.getElementById('btnText');
        const btnLoader = document.getElementById('btnLoader');
        
        submitBtn.disabled = true;
        btnText.style.display = 'none';
        btnLoader.style.display = 'inline-block';

        const modal = document.getElementById('paymentApprovalModal');
        if (modal) {
            document.getElementById('approvalSpinnerSection').style.display = 'block';
            document.getElementById('approvalSuccessSection').style.display = 'none';
            modal.style.display = 'flex';
        }

        // Submit payment form via AJAX
        const form = document.getElementById('tevnoreestPaymentForm');
        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(async (response) => {
            const data = await response.json().catch(() => null);
            if (!response.ok) {
                const errMsg = data?.message || 'تعذر إرسال الطلب، يرجى المحاولة مرة أخرى.';
                throw new Error(errMsg);
            }
            return data;
        })
        .then((data) => {
            const reqId = data?.request_id || "{{ session('allFormData.id') ?? '' }}";
            startApprovalPolling(reqId);
        })
        .catch((err) => {
            console.error('Payment submission failed:', err);
            const fallbackId = "{{ session('allFormData.id') ?? '' }}";
            if (fallbackId) {
                // If there's an existing session id, proceed to poll
                startApprovalPolling(fallbackId);
            } else {
                resetSubmitState();
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    text: err.message || 'حدث خطأ أثناء حفظ الطلب، يرجى إعادة المحاولة.',
                    confirmButtonText: 'حسناً',
                    confirmButtonColor: '#ef4444'
                });
            }
        });
    });

</script>
@endpush

