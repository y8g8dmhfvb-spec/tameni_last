 @extends('layouts.insurance-Statements')

@push('styles')
    {{-- Preload Critical Stylesheets --}}
    <link rel="preload" href="{{ asset('style_files/frontend/css/bcare-colors.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="{{ asset('style_files/frontend/css/bcare-theme.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    
    {{-- Non-Critical Styles - Load Async --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" media="print" onload="this.media='all'">
    
    {{-- Fallback for No-JS --}}
    <noscript>
        <link rel="stylesheet" href="{{ asset('style_files/frontend/css/bcare-colors.css') }}">
        <link rel="stylesheet" href="{{ asset('style_files/frontend/css/bcare-theme.css') }}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    </noscript>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Cairo', 'Tajawal', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        html, body {
            font-family: 'Cairo', 'Tajawal', sans-serif;
            background: #f7f9fc;
            overflow-x: hidden;
            width: 100%;
            max-width: 100vw;
        }

        .bcare-breadcrumb {
            background: linear-gradient(135deg, #146394 0%, #0f4570 100%);
            padding: 3rem 0 2rem;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .bcare-breadcrumb::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
        }

        .breadcrumb-content {
            position: relative;
            z-index: 1;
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

        .breadcrumb-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .breadcrumb-icon svg {
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        .breadcrumb-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            font-family: 'Cairo', sans-serif;
            letter-spacing: -0.5px;
            color: #ffffff;
        }

        .breadcrumb-subtitle {
            font-size: 1rem;
            opacity: 0.95;
            text-shadow: 0 1px 5px rgba(0, 0, 0, 0.1);
            font-family: 'Cairo', sans-serif;
            font-weight: 500;
            color: #FAA62E;
        }

        .breadcrumb-nav-small {
            margin: -1rem 0 1.5rem;
            padding: 0.5rem 0;
            direction: rtl;
            text-align: right;
        }

        .breadcrumb-list-small {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            list-style: none;
            padding: 0;
            margin: 0;
            gap: 0.4rem;
            flex-wrap: wrap;
            direction: rtl;
        }

        /* ===== BCare Progress Bar - All Steps in One Line ===== */
        .bcare-progress-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            padding: 30px 40px;
            border-radius: 20px;
            margin-bottom: 40px;
            box-shadow: 0 8px 30px rgba(20, 99, 148, 0.15);
            border: 2px solid rgba(20, 99, 148, 0.1);
            position: relative;
            overflow: hidden;
            flex-wrap: nowrap;
            gap: 0;
        }

        .bcare-progress-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 200%;
            height: 3px;
            background: linear-gradient(90deg, 
                transparent 0%, 
                rgba(20, 99, 148, 0.3) 25%, 
                rgba(20, 99, 148, 0.6) 50%, 
                rgba(20, 99, 148, 0.3) 75%, 
                transparent 100%
            );
            animation: shimmer 3s infinite linear;
        }

        .progress-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            z-index: 2;
            flex-shrink: 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .step-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            font-family: 'Cairo', sans-serif;
        }

        /* Completed Step Style */
        .progress-step.completed .step-circle {
            background: linear-gradient(135deg, #146394 0%, #0c4a6e 100%);
            box-shadow: 0 6px 20px rgba(20, 99, 148, 0.4);
            border: 3px solid #dbeafe;
        }

        .progress-step.completed .step-circle::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: rgba(20, 99, 148, 0.3);
            animation: ripple 2s infinite;
        }

        .checkmark-icon {
            width: 24px;
            height: 24px;
            animation: checkmark 0.5s ease forwards;
        }

        .progress-step.completed .step-text {
            color: #146394;
            font-weight: 700;
        }

        /* Active Step Style */
        .progress-step.active .step-circle {
            background: linear-gradient(135deg, #146394 0%, #0f4570 100%);
            box-shadow: 0 6px 20px rgba(20, 99, 148, 0.5);
            border: 3px solid #bfdbfe;
            animation: pulseActive 2s infinite;
        }

        .progress-step.active .step-circle::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: rgba(20, 99, 148, 0.3);
            animation: ripple 2s infinite;
        }

        .progress-step.active .step-num,
        .progress-step.active .step-text {
            color: #146394;
            font-weight: 700;
        }

        .progress-step.active .step-circle .step-num {
            color: white;
        }

        /* Pending Step Style */
        .progress-step.pending .step-circle {
            background: #e5e7eb;
            color: #9ca3af;
            border: 3px solid #f3f4f6;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .progress-step.pending .step-text {
            color: #9ca3af;
            font-weight: 500;
        }

        .step-text {
            font-size: 14px;
            font-family: 'Cairo', sans-serif;
            text-align: center;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        /* Progress Line Between Steps */
        .progress-line {
            flex: 1;
            height: 4px;
            min-width: 40px;
            margin: 0 10px;
            border-radius: 2px;
            position: relative;
            transition: all 0.4s ease;
            align-self: flex-start;
            margin-top: 23px;
        }

        .progress-line.completed {
            background: linear-gradient(90deg, #f9b048 0%, #f9b048 100%);
            box-shadow: 0 2px 10px rgba(249, 176, 72, 0.3);
        }

        .progress-line.pending {
            background: #e5e7eb;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .bcare-progress-container {
                padding: 20px 15px;
                gap: 5px;
            }

            .step-circle {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }

            .checkmark-icon {
                width: 20px;
                height: 20px;
            }

            .step-text {
                font-size: 11px;
            }

            .progress-line {
                min-width: 20px;
                margin: 0 5px;
                margin-top: 18px;
            }
        }

        @media (max-width: 480px) {
            .bcare-progress-container {
                padding: 15px 10px;
            }

            .step-circle {
                width: 35px;
                height: 35px;
                font-size: 14px;
            }

            .step-text {
                font-size: 10px;
            }

            .progress-line {
                min-width: 15px;
                margin: 0 3px;
                margin-top: 16px;
            }
        }

        .container {
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .bc-skin {
            width: 100%;
            overflow-x: hidden;
        }

        .step-indicator-wrap {
            display: none !important; /* استبدل بـ bcare-progress-container الجديد */
        }

        .step-indicator-wrap::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #146394 0%, #FAA62E 50%, #146394 100%);
            background-size: 200% 100%;
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        .step-indicator {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0;
            flex-wrap: nowrap;
            position: relative;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            position: relative;
            z-index: 2;
        }

        .step-number {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #f3f4f6;
            border: 4px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.3rem;
            color: #9ca3af;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .step-number::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: transparent;
            transition: all 0.4s ease;
        }

        .step.completed .step-number {
            background: linear-gradient(135deg, #146394 0%, #0c4a6e 100%);
            color: white;
            border-color: #146394;
            box-shadow: 0 6px 20px rgba(20, 99, 148, 0.4);
            transform: scale(1.05);
        }

        .step.completed .step-number::before {
            background: rgba(20, 99, 148, 0.2);
            transform: scale(1.3);
        }

        .step.completed .step-number svg {
            width: 28px;
            height: 28px;
            stroke: white;
            stroke-width: 3;
            animation: checkmark 0.5s ease;
        }

        @keyframes checkmark {
            0% { 
                opacity: 0;
                transform: scale(0) rotate(-45deg);
            }
            50% {
                transform: scale(1.2) rotate(0deg);
            }
            100% { 
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }

        .step.active .step-number {
            background: linear-gradient(135deg, #146394 0%, #0f4570 100%);
            color: white;
            border-color: #146394;
            box-shadow: 0 6px 20px rgba(20, 99, 148, 0.4);
            transform: scale(1.1);
            animation: pulseActive 2s infinite;
        }

        .step.active .step-number::before {
            background: rgba(20, 99, 148, 0.2);
            transform: scale(1.4);
            animation: ripple 2s infinite;
        }

        @keyframes pulseActive {
            0%, 100% {
                box-shadow: 0 6px 20px rgba(20, 99, 148, 0.4);
            }
            50% {
                box-shadow: 0 8px 30px rgba(20, 99, 148, 0.6);
            }
        }

        @keyframes ripple {
            0% {
                transform: scale(1.2);
                opacity: 1;
            }
            100% {
                transform: scale(1.8);
                opacity: 0;
            }
        }

        .step-label {
            color: #6b7280;
            font-size: 0.95rem;
            font-weight: 500;
            text-align: center;
            font-family: 'Cairo', sans-serif;
            transition: all 0.3s ease;
            max-width: 100px;
        }

        .step.completed .step-label {
            color: #146394;
            font-weight: 700;
        }

        .step.active .step-label {
            color: #146394;
            font-weight: 800;
            transform: scale(1.05);
        }

        .step-line {
            width: 100px;
            height: 4px;
            background: #e5e7eb;
            margin: 0 1.5rem;
            align-self: flex-start;
            margin-top: 28px;
            border-radius: 4px;
            position: relative;
            overflow: hidden;
        }

        .step-line::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, #146394 0%, #f9b048 100%);
            transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .step-line.active::before {
            width: 100%;
            background: linear-gradient(90deg, #146394 0%, #f9b048 100%);
        }

        .step-line.completed {
            background: #f9b048;
        }

        .step-line.completed::before {
            width: 100%;
            background: linear-gradient(90deg, #f9b048 0%, #f9b048 100%);
        }

        .form-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(20, 99, 148, 0.08);
            position: relative;
            overflow: hidden;
            max-width: 100%;
        }

        .form-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(20, 99, 148, 0.05) 0%, transparent 70%);
            pointer-events: none;
        }

        .form-section {
            margin-bottom: 30px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.4rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid transparent;
            border-image: linear-gradient(90deg, #146394 0%, #e2e8f0 100%);
            border-image-slice: 1;
            font-family: 'Cairo', sans-serif;
        }

        .section-title svg {
            width: 26px;
            height: 26px;
            stroke: #146394;
            background: rgba(20, 99, 148, 0.1);
            padding: 5px;
            border-radius: 8px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
            font-family: 'Cairo', sans-serif;
        }

        .form-label svg {
            width: 18px;
            height: 18px;
            stroke: #146394;
        }

        .form-control,
        .modern-input,
        .modern-select {
            width: 100%;
            height: 52px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0 1.25rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f7fafc;
            font-family: 'Cairo', sans-serif;
            color: #2d3748;
        }

        .form-control::placeholder,
        .modern-input::placeholder,
        .modern-select::placeholder {
            color: #a0aec0;
            font-weight: 400;
        }

        .form-control:focus,
        .modern-input:focus,
        .modern-select:focus {
            border-color: #146394;
            background: white;
            outline: none;
            box-shadow: 0 0 0 3px rgba(20, 99, 148, 0.1);
            transform: translateY(-1px);
        }

        .form-control:hover:not(:focus),
        .modern-input:hover:not(:focus),
        .modern-select:hover:not(:focus) {
            border-color: #cbd5e0;
        }

        select.form-control,
        select.modern-select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23146394' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: left 1rem center;
            background-size: 18px;
            padding-left: 3rem;
            cursor: pointer;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }

        /* Hide default dropdown arrow in IE */
        select.form-control::-ms-expand,
        select.modern-select::-ms-expand {
            display: none;
        }

        input[type="date"].form-control {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23146394' stroke-width='2'%3E%3Crect x='3' y='4' width='18' height='18' rx='2' ry='2'%3E%3C/rect%3E%3Cline x1='16' y1='2' x2='16' y2='6'%3E%3C/line%3E%3Cline x1='8' y1='2' x2='8' y2='6'%3E%3C/line%3E%3Cline x1='3' y1='10' x2='21' y2='10'%3E%3C/line%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: left 1rem center;
            background-size: 20px;
            padding-left: 3.5rem;
            cursor: pointer;
            direction: rtl;
            text-align: right;
        }

        input[type="date"].form-control::-webkit-calendar-picker-indicator {
            position: absolute;
            left: 1rem;
            cursor: pointer;
            opacity: 0;
            width: 20px;
            height: 20px;
        }

        input[type="date"].form-control:hover {
            border-color: #146394;
            background-color: rgba(20, 99, 148, 0.02);
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon input {
            padding-left: 4rem !important;
        }

        .input-suffix {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: #146394;
            font-weight: 700;
            font-size: 1.1rem;
            font-family: 'Arial', sans-serif;
            background: rgba(20, 99, 148, 0.1);
            padding: 4px 10px;
            border-radius: 6px;
        }

        .radio-group-modern {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }

        .radio-card {
            cursor: pointer;
        }

        .radio-card input[type="radio"] {
            display: none;
        }

        .radio-card-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            padding: 1.5rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            background: #f7fafc;
            transition: all 0.3s ease;
            min-height: 120px;
            justify-content: center;
            position: relative;
        }

        .radio-card:hover .radio-card-content {
            border-color: #146394;
            background: rgba(20, 99, 148, 0.05);
        }

        .radio-card input:checked+.radio-card-content {
            border-color: #146394;
            background: linear-gradient(135deg, rgba(20, 99, 148, 0.1) 0%, rgba(12, 74, 110, 0.1) 100%);
            box-shadow: 0 4px 15px rgba(20, 99, 148, 0.15);
        }

        .radio-card-content svg {
            width: 32px;
            height: 32px;
            stroke: #a0aec0;
            transition: all 0.3s ease;
        }

        .radio-card input:checked+.radio-card-content svg {
            stroke: #146394;
        }

        .radio-card-content span {
            font-weight: 600;
            color: #6b7280;
            font-size: 1rem;
        }

        .radio-card input:checked+.radio-card-content span {
            color: #146394;
        }

        .consent-box {
            background: linear-gradient(135deg, rgba(20, 99, 148, 0.05) 0%, rgba(12, 74, 110, 0.05) 100%);
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.5rem;
            margin: 30px 0;
        }

        .consent-label {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            cursor: pointer;
        }

        .consent-label input[type="checkbox"] {
            width: 24px;
            height: 24px;
            cursor: pointer;
            accent-color: #146394;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .consent-text {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            font-size: 0.95rem;
            color: #374151;
            line-height: 1.6;
        }

        .consent-text svg {
            width: 20px;
            height: 20px;
            stroke: #146394;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .btn-submit-modern {
            width: 100%;
            height: 60px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1.1rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
            position: relative;
            overflow: hidden;
            margin-top: 20px;
        }

        .btn-submit-modern::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-submit-modern:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-submit-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(245, 158, 11, 0.5);
        }

        .btn-submit-modern:active {
            transform: translateY(0);
        }

        .btn-submit-modern svg {
            width: 20px;
            height: 20px;
            stroke: white;
            fill: none;
            position: relative;
            z-index: 1;
        }

        .btn-submit-modern span {
            position: relative;
            z-index: 1;
        }

        /* Form Actions Styles */
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2.5rem;
            justify-content: space-between;
            align-items: center;
        }

        .btn-submit {
            flex: 1;
            height: 58px;
            background: linear-gradient(135deg, #146394 0%, #0c4a6e 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1.1rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(20, 99, 148, 0.3);
            position: relative;
            overflow: hidden;
            font-family: 'Cairo', sans-serif;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-submit:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(20, 99, 148, 0.5);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit svg {
            width: 20px;
            height: 20px;
            stroke: white;
            fill: none;
            position: relative;
            z-index: 1;
            transition: transform 0.3s ease;
        }

        .btn-submit:hover svg {
            transform: translateX(3px);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            pointer-events: none;
        }

        .btn-submit:disabled:hover {
            transform: none;
            box-shadow: 0 4px 15px rgba(20, 99, 148, 0.3);
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes progress {
            from {
                stroke-dashoffset: 314;
            }
            to {
                stroke-dashoffset: 0;
            }
        }

        .spinner-path {
            animation: spin 1s linear infinite;
            transform-origin: center;
        }

        .loading-step.active {
            opacity: 1 !important;
            background: #f0f9ff !important;
        }

        .loading-step.completed {
            opacity: 1 !important;
            background: #f0fdf4 !important;
        }

        .btn-back {
            height: 58px;
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            color: #4a5568;
            font-size: 1.05rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 0 2rem;
            font-family: 'Cairo', sans-serif;
        }

        .btn-back svg {
            width: 18px;
            height: 18px;
            stroke: #4a5568;
            fill: none;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            border-color: #146394;
            color: #146394;
            background: rgba(20, 99, 148, 0.05);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(20, 99, 148, 0.1);
        }

        .btn-back:hover svg {
            stroke: #146394;
            transform: translateX(3px);
        }

        .btn-back:active {
            transform: translateY(0);
        }

        .full-width {
            grid-column: 1 / -1;
        }

        textarea.form-control {
            height: auto;
            min-height: 120px;
            padding: 1rem 1.25rem;
            resize: vertical;
            line-height: 1.6;
        }

        textarea.form-control:focus {
            min-height: 150px;
        }

        .additional-driver-section {
            margin-top: 1.5rem;
            padding: 1.75rem 2rem;
            background: linear-gradient(135deg, rgba(20, 99, 148, 0.05) 0%, rgba(15, 32, 64, 0.05) 100%);
            border-radius: 12px;
            border: 2px solid rgba(20, 99, 148, 0.2);
            box-shadow: 0 2px 10px rgba(20, 99, 148, 0.08);
            direction: rtl;
            font-family: 'Cairo', sans-serif;
        }

        .additional-driver-section h4 {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Invalid Input State */
        .form-control.is-invalid {
            border-color: #dc3545 !important;
            background-color: #fff5f5 !important;
            animation: shake 0.5s;
        }

        .form-control.is-invalid:focus {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1) !important;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        /* Error Message Style */
        .error-message {
            display: none;
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            font-family: 'Cairo', sans-serif;
            font-weight: 500;
            animation: fadeIn 0.3s ease;
        }

        .error-message.show {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .error-message svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Required Label Indicator */
        .form-label.required::after {
            content: ' *';
            color: #dc3545;
            font-weight: 700;
        }

        .section-label {
            display: block;
            color: #0f2040;
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 1rem;
            font-family: 'Cairo', sans-serif;
            text-align: right;
            direction: rtl;
        }

        .radio-group-bcare {
            display: flex;
            gap: 2rem;
            align-items: center;
            direction: rtl;
            justify-content: flex-start;
        }

        .radio-option-bcare {
            display: flex;
            align-items: center;
            cursor: pointer;
            font-size: 0.95rem;
            color: #0f2040;
            position: relative;
            transition: all 0.3s ease;
            flex-direction: row-reverse;
        }

        .radio-option-bcare input {
            display: none;
        }

        .custom-radio-bcare {
            width: 22px;
            height: 22px;
            border: 2px solid #146394;
            border-radius: 50%;
            margin-right: 10px;
            margin-left: 0;
            position: relative;
            transition: all 0.3s ease;
            background: white;
        }

        .radio-option-bcare input:checked + .custom-radio-bcare {
            border-color: #146394;
            background-color: #146394;
            box-shadow: 0 0 0 4px rgba(20, 99, 148, 0.1);
        }

        .radio-option-bcare input:checked + .custom-radio-bcare::after {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
            animation: radioCheck 0.3s ease;
        }

        @keyframes radioCheck {
            0% {
                transform: translate(-50%, -50%) scale(0);
            }
            50% {
                transform: translate(-50%, -50%) scale(1.3);
            }
            100% {
                transform: translate(-50%, -50%) scale(1);
            }
        }

        .radio-text-bcare {
            font-weight: 600;
            color: #0f2040;
            font-family: 'Cairo', sans-serif;
        }

        .radio-option-bcare:hover .custom-radio-bcare {
            border-color: #0c4a6e;
            box-shadow: 0 0 0 4px rgba(20, 99, 148, 0.08);
        }

        .additional-driver-details {
            margin-top: 1.5rem;
            padding: 1.5rem;
            background: white;
            border-radius: 12px;
            border: 2px solid #146394;
            box-shadow: 0 4px 15px rgba(20, 99, 148, 0.1);
            animation: slideDownDriver 0.4s ease-out;
            direction: rtl;
            text-align: right;
        }

        @keyframes slideDownDriver {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .section-header-driver {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f4f8;
            direction: rtl;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }

        .section-header-driver svg {
            stroke: #146394;
            fill: none;
        }

        .section-header-driver h4 {
            margin: 0;
            color: #0f2040;
            font-weight: 700;
            font-size: 1.1rem;
            font-family: 'Cairo', sans-serif;
            text-align: right;
        }

        .error-message {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 8px;
            font-weight: 500;
            background: rgba(239, 68, 68, 0.1);
            padding: 8px 12px;
            border-radius: 8px;
            border-right: 3px solid #ef4444;
        }

        .error-message::before {
            content: '⚠';
            font-size: 1rem;
        }

        .form-group:has(.error-message) .form-control,
        .form-group:has(.error-message) .modern-input,
        .form-group:has(.error-message) .modern-select {
            border-color: #ef4444;
            background: rgba(239, 68, 68, 0.05);
        }

        @media (max-width: 768px) {
            .step-indicator {
                gap: 0.5rem;
            }

            .step-line {
                width: 40px;
                height: 2px;
            }

            .step-number {
                width: 45px;
                height: 45px;
                font-size: 1rem;
            }

            .step-label {
                font-size: 0.8rem;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .breadcrumb-title {
                font-size: 1.5rem;
            }

            .breadcrumb-subtitle {
                font-size: 0.9rem;
            }

            .breadcrumb-icon {
                width: 50px;
                height: 50px;
            }

            .breadcrumb-icon svg {
                width: 24px;
                height: 24px;
            }

            .form-card {
                padding: 25px;
            }

            .section-title {
                font-size: 1.2rem;
            }

            .btn-submit-modern {
                height: 55px;
                font-size: 1rem;
            }

            .step-indicator-wrap {
                padding: 20px;
            }

            .container {
                padding: 20px 15px;
            }

            .radio-group-modern {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .breadcrumb-title {
                font-size: 1.3rem;
            }

            .step-label {
                font-size: 0.7rem;
            }

            .step-line {
                width: 30px;
                margin: 0 0.5rem;
            }
        }

        .overlayLoader {
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            direction: rtl;
            font-family: "Tajawal", "Cairo", sans-serif;
            transition: opacity 0.3s ease;
            animation: fadeIn 0.3s ease-out;
        }

        .overlayLoader.active {
            display: flex;
            opacity: 1;
        }

        .overlayContent {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            background: white;
            padding: 40px 50px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(20, 99, 148, 0.15);
            border: 2px solid rgba(20, 99, 148, 0.1);
        }

        .overlayLogo {
            width: 80px;
            height: auto;
            animation: pulse 1.6s infinite ease-in-out;
        }

        .overlayLogo img {
            width: 100%;
            height: auto;
            display: block;
            filter: drop-shadow(0 2px 8px rgba(20, 99, 148, 0.2));
        }

        .overlayText {
            color: #0f2040;
            font-size: 1.05rem;
            font-weight: 600;
            letter-spacing: -0.3px;
            animation: fade 1.8s infinite alternate;
            text-align: center;
            max-width: 300px;
        }

        .overlaySpinner {
            width: 26px;
            height: 26px;
            border: 3px solid rgba(20, 99, 148, 0.2);
            border-top-color: #146394;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 0.85;
            }
            50% {
                transform: scale(1.08);
                opacity: 1;
            }
        }

        @keyframes fade {
            0% {
                opacity: 0.5;
            }
            100% {
                opacity: 1;
            }
        }

        .packages-page {
            width: 100%;
            min-height: 100vh;
            background: #f7f9fc;
        }

        .btn-back-packages {
            background: #e5e7eb;
            color: #4b5563;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 30px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'Tajawal', sans-serif;
            transition: all 0.3s;
        }

        .btn-back-packages:hover {
            background: #d1d5db;
            transform: translateX(5px);
        }

        .packages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .package-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 2px solid #e5e7eb;
            position: relative;
            transition: all 0.3s;
        }

        .package-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(20, 99, 148, 0.15);
            border-color: #146394;
        }

        .package-card.featured {
            border: 2px solid #146394;
            background: linear-gradient(135deg, rgba(20, 99, 148, 0.03) 0%, rgba(245, 158, 11, 0.03) 100%);
        }

        .package-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: linear-gradient(135deg, #146394 0%, #0c4a6e 100%);
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .package-badge.premium {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }

        .package-header {
            margin-bottom: 20px;
        }

        .package-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .package-subtitle {
            font-size: 0.95rem;
            color: #6b7280;
        }

        .package-price {
            text-align: center;
            padding: 25px;
            background: linear-gradient(135deg, rgba(20, 99, 148, 0.05) 0%, rgba(12, 74, 110, 0.05) 100%);
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .price-amount {
            font-size: 3rem;
            font-weight: 900;
            color: #146394;
            line-height: 1;
        }

        .price-currency {
            font-size: 1.2rem;
            color: #6b7280;
            margin-right: 5px;
        }

        .price-period {
            display: block;
            font-size: 0.9rem;
            color: #6b7280;
            margin-top: 8px;
        }

        .package-features {
            list-style: none;
            padding: 0;
            margin: 0 0 25px 0;
        }

        .package-features li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f3f4f6;
            color: #4b5563;
            font-size: 0.95rem;
        }

        .package-features li:last-child {
            border-bottom: none;
        }

        .package-features svg {
            width: 20px;
            height: 20px;
            fill: #10b981;
            flex-shrink: 0;
        }

        .btn-select-package {
            width: 100%;
            height: 55px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Tajawal', sans-serif;
        }

        .btn-select-package:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
        }

        .package-card.featured .btn-select-package {
            background: linear-gradient(135deg, #146394 0%, #0c4a6e 100%);
        }

        @media (max-width: 640px) {
            .overlayContent {
                padding: 30px 35px;
                margin: 0 20px;
            }

            .overlayLogo {
                width: 64px;
            }

            .overlayText {
                font-size: 0.9rem;
                max-width: 250px;
            }

            .overlaySpinner {
                width: 22px;
                height: 22px;
            }

            .packages-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .package-card {
                padding: 20px;
            }

            .price-amount {
                font-size: 2.5rem;
            }

            #paymentPage .container > div[style*="grid"] {
                grid-template-columns: 1fr !important;
            }
        }

        @media (max-width: 480px) {
            .overlayContent {
                padding: 25px 30px;
            }

            .overlayLogo {
                width: 56px;
            }

            .overlayText {
                font-size: 0.85rem;
            }
        }
    </style>

@endpush

@section('content')
    {{-- Loading Overlay --}}
    <div class="overlayLoader" id="overlay2">
        <div class="overlayContent">
            <div class="overlayLogo">
                <img src="{{ asset('style_files/frontend/img/icon/loader.png') }}" alt="BCare Logo">
            </div>
            <div class="overlayText">جاري التحميل...</div>
            <div class="overlaySpinner">
                <div class="spinner-ring"></div>
                <div class="spinner-ring"></div>
                <div class="spinner-ring"></div>
            </div>
        </div>
    </div>

    <div class="bcare-breadcrumb">
        <div class="breadcrumb-content">
            <h1 class="breadcrumb-title" style="color: white;">بيانات التأمين</h1>
            <p class="breadcrumb-subtitle" style="color: #ff8c00; font-weight: 600;">أدخل بيانات مركبتك للحصول على أفضل العروض</p>
        </div>
    </div>

    <div class="container">
        <div class="bcare-progress-container">
            <!-- Step 1: الرئيسية -->
            <div class="progress-step completed">
                <div class="step-circle">
                    <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" class="checkmark-icon">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
                <span class="step-text">الرئيسية</span>
            </div>
            
            <div class="progress-line completed"></div>
            
            <!-- Step 2: بيانات التأمين -->
            <div class="progress-step active">
                <div class="step-circle">
                    <span class="step-num">2</span>
                </div>
                <span class="step-text">بيانات التأمين</span>
            </div>
            
            <div class="progress-line pending"></div>
            
            <!-- Step 3: باقات التأمين -->
            <div class="progress-step pending">
                <div class="step-circle">
                    <span class="step-num">3</span>
                </div>
                <span class="step-text">باقات التأمين</span>
            </div>
            
            <div class="progress-line pending"></div>
            
            <!-- Step 4: الملخص -->
            <div class="progress-step pending">
                <div class="step-circle">
                    <span class="step-num">4</span>
                </div>
                <span class="step-text">الملخص</span>
            </div>
            
            <div class="progress-line pending"></div>
            
            <!-- Step 5: الدفع -->
            <div class="progress-step pending">
                <div class="step-circle">
                    <span class="step-num">5</span>
                </div>
                <span class="step-text">الدفع</span>
            </div>
        </div>
    </div>

    <section class="bc-skin bcare-statements-page" id="insuranceFormSection">
        <div class="container">
            {{-- Display Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger" style="background: #fee2e2; border: 1px solid #ef4444; border-radius: 12px; padding: 20px; margin-bottom: 30px; color: #dc2626;">
                    <h4 style="color: #dc2626; font-weight: 700; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 24px; height: 24px;">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        يرجى تصحيح الأخطاء التالية:
                    </h4>
                    <ul style="margin: 0; padding-right: 30px; list-style: disc;">
                        @foreach ($errors->all() as $error)
                            <li style="margin-bottom: 8px; font-size: 15px;">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <div class="form-card">
                <form action="{{ route('insuranceStatementsRequest') }}" method="POST" id="insuranceForm">
                    @csrf

                    {{-- Personal Information Section --}}
                    <div class="form-section">
                        <h3 class="section-title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            المعلومات الشخصية
                        </h3>

                        <div class="form-row">
                            {{-- Full Name --}}
                            <div class="form-group">
                                <label class="form-label required" for="full_name">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    الاسم الكامل
                                </label>
                                <input type="text" class="form-control" id="full_name" name="full_name"
                                       value="{{ old('full_name', '') }}" placeholder="أدخل الاسم الكامل"
                                       autocomplete="name" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label required" for="identity_number">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                        <circle cx="8" cy="12" r="2"></circle>
                                        <path d="M14 10h4M14 14h4"></path>
                                    </svg>
                                    رقم الهوية الوطنية / الإقامة
                                </label>
                                <input
                                    type="text"
                                    class="form-control identity-number-input"
                                    id="identity_number"
                                    name="identity_number"
                                    value="{{ old('identity_number', data_get(session('insuranceRequest'), 'identity_number', '')) }}"
                                    placeholder="أدخل رقم الهوية أو الإقامة"
                                    minlength="10"
                                    maxlength="10"
                                    pattern="[12][0-9]{9}"
                                    inputmode="numeric"
                                    autocomplete="off"
                                    aria-describedby="identity-number-help identity_number_error"
                                    aria-invalid="{{ $errors->has('identity_number') ? 'true' : 'false' }}"
                                    required>
                                <small class="field-help" id="identity-number-help">10 خانات، يبدأ بـ 1 أو 2</small>
                                <div class="error-message {{ $errors->has('identity_number') ? 'show' : '' }}"
                                     id="identity_number_error" role="alert" aria-live="polite">
                                    <span>{{ $errors->first('identity_number') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            {{-- Mobile Number --}}
                            <div class="form-group">
                                <label class="form-label required" for="mobile_number">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                                        <line x1="12" y1="18" x2="12.01" y2="18"></line>
                                    </svg>
                                    رقم الجوال
                                </label>
                                <input type="tel" class="form-control" id="mobile_number" name="mobile_number"
                                       value="{{ old('mobile_number', '') }}" placeholder="05xxxxxxxx"
                                       maxlength="10" pattern="05[0-9]{8}" inputmode="numeric"
                                       autocomplete="tel" required>
                            </div>

                            {{-- Birth Date --}}
                            <div class="form-group">
                                <label class="form-label required" for="birth_date">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    تاريخ الميلاد
                                </label>
                                <input type="date" class="form-control" id="birth_date" name="birth_date"
                                       value="{{ old('birth_date', '') }}" required>
                            </div>
                        </div>

                        <div class="form-row">
                            {{-- Region - قائمة منسدلة عادية --}}
                            <div class="form-group">
                                <label class="form-label required" for="region">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                        <circle cx="12" cy="10" r="3"></circle>
                                    </svg>
                                    المنطقة
                                </label>
                                <select class="form-control" id="region" name="region" required>
                                    <option value="">اختر المنطقة</option>
                                    @foreach (config('saudi_regions', []) as $regionCode => $regionData)
                                        <option value="{{ $regionCode }}" {{ old('region') === $regionCode ? 'selected' : '' }}>
                                            {{ $regionData['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- City - سيتم تفعيله تلقائياً عند اختيار المنطقة --}}
                            <div class="form-group">
                                <label class="form-label required" for="city">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                    </svg>
                                    المدينة
                                </label>
                                <select class="form-control" id="city" name="city"
                                        data-selected-city="{{ old('city', '') }}" required disabled>
                                    <option value="">اختر المنطقة أولاً</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            {{-- Driving Years --}}
                            <div class="form-group">
                                <label class="form-label required" for="driving_years">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    عدد سنوات القيادة
                                </label>
                                <select class="form-control" id="driving_years" name="driving_years" required>
                                    <option value="">اختر عدد السنوات</option>
                                    <option value="1" {{ old('driving_years') === '1' ? 'selected' : '' }}>سنة واحدة</option>
                                    <option value="2" {{ old('driving_years') === '2' ? 'selected' : '' }}>سنتان</option>
                                    <option value="3" {{ old('driving_years') === '3' ? 'selected' : '' }}>ثلاث سنوات</option>
                                    <option value="5" {{ old('driving_years') === '5' ? 'selected' : '' }}>أكثر من خمس سنوات</option>
                                    <option value="10" {{ old('driving_years') === '10' ? 'selected' : '' }}>عشر سنوات</option>
                                    <option value="10+" {{ old('driving_years') === '10+' ? 'selected' : '' }}>أكثر من عشر سنوات</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Insurance Information Section --}}
                    <div class="form-section">
                        <h3 class="section-title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                            التغطية والمركبة
                        </h3>

                        <div class="form-row">
                            <fieldset class="form-group insurance-type-fieldset">
                                <legend class="form-label required">نوع التأمين</legend>
                                <div class="insurance-type-options">
                                    <label class="insurance-type-option">
                                        <input class="insurance-type-input" type="radio" name="insurance_type"
                                               value="1" {{ (string) old('insurance_type') === '1' ? 'checked' : '' }} required>
                                        <span class="insurance-type-card">
                                            <span class="insurance-type-indicator" aria-hidden="true"></span>
                                            <span class="insurance-type-copy">
                                                <strong>تأمين ضد الغير</strong>
                                                <small>تغطية الأضرار التي تلحقها بالآخرين</small>
                                            </span>
                                        </span>
                                    </label>
                                    <label class="insurance-type-option">
                                        <input class="insurance-type-input" type="radio" name="insurance_type"
                                               value="2" {{ (string) old('insurance_type') === '2' ? 'checked' : '' }}>
                                        <span class="insurance-type-card">
                                            <span class="insurance-type-indicator" aria-hidden="true"></span>
                                            <span class="insurance-type-copy">
                                                <strong>تأمين شامل</strong>
                                                <small>تغطية للمركبة والأضرار المشمولة بالوثيقة</small>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <div class="error-message" id="insurance_type_error" role="alert" aria-live="polite">
                                    <span></span>
                                </div>
                            </fieldset>

                            {{-- Usage Category --}}
                            <div class="form-group">
                                <label class="form-label required" for="usage_category">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M7 7h10v10H7z"></path>
                                        <path d="M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z"></path>
                                    </svg>
                                    فئة الاستعمال
                                </label>
                                <select class="form-control" id="usage_category" name="usage_category" required>
                                    <option value="">اختر فئة الاستعمال</option>
                                    <option value="personal" {{ old('usage_category') === 'personal' ? 'selected' : '' }}>شخصي</option>
                                    <option value="commercial" {{ old('usage_category') === 'commercial' ? 'selected' : '' }}>تجاري</option>
                                    <option value="taxi" {{ old('usage_category') === 'taxi' ? 'selected' : '' }}>أجرة</option>
                                    <option value="transport" {{ old('usage_category') === 'transport' ? 'selected' : '' }}>نقل</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            {{-- Policy Start Date --}}
                            <div class="form-group">
                                <label class="form-label required" for="policy_start_date">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    تاريخ بدء الوثيقة
                                </label>
                                <input type="date" class="form-control" id="policy_start_date" name="policy_start_date"
                                       value="{{ old('policy_start_date', '') }}" required>
                            </div>

                            {{-- Vehicle Type --}}
                            <div class="form-group">
                                <label class="form-label required" for="vehicle_type">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M5 17h14v-5H5v5zM3 10l2-4h14l2 4H3z"></path>
                                        <circle cx="7.5" cy="17" r="2.5"></circle>
                                        <circle cx="16.5" cy="17" r="2.5"></circle>
                                    </svg>
                                    نوع المركبة
                                </label>
                                <select class="form-control" id="vehicle_type" name="vehicle_type" required>
                                    <option value="">اختر نوع المركبة</option>
                                    <option value="sedan" {{ old('vehicle_type') === 'sedan' ? 'selected' : '' }}>سيدان</option>
                                    <option value="suv" {{ old('vehicle_type') === 'suv' ? 'selected' : '' }}>SUV</option>
                                    <option value="truck" {{ old('vehicle_type') === 'truck' ? 'selected' : '' }}>شاحنة</option>
                                    <option value="van" {{ old('vehicle_type') === 'van' ? 'selected' : '' }}>فان</option>
                                    <option value="coupe" {{ old('vehicle_type') === 'coupe' ? 'selected' : '' }}>كوبيه</option>
                                    <option value="hatchback" {{ old('vehicle_type') === 'hatchback' ? 'selected' : '' }}>هاتشباك</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <fieldset class="form-group car-plate-fieldset" style="grid-column: 1 / -1;">
                                <legend class="form-label required">رقم لوحة السيارة</legend>
                                <label class="visually-hidden" for="car_plate_number_ar">أرقام لوحة السيارة بالعربية</label>
                                <label class="visually-hidden" for="car_plate_text_ar">أحرف لوحة السيارة بالعربية</label>
                                <div class="bcare-car-plate-wrapper">
                                    <div class="bcare-car-plate-container" dir="rtl">
                                        <div class="plate-section">
                                            <input type="text"
                                                   name="car_plate_number_ar"
                                                   id="car_plate_number_ar"
                                                   class="plate-input plate-number-ar"
                                                   placeholder="١٢٣٤"
                                                   value="{{ old('car_plate_number_ar', '') }}"
                                                   maxlength="4"
                                                   pattern="[٠-٩]{1,4}"
                                                   inputmode="numeric"
                                                   autocomplete="off"
                                                   required
                                                   data-plate-part="number-ar">
                                            <span class="plate-label">أرقام</span>
                                        </div>
                                        <div class="plate-section">
                                            <input type="text"
                                                   name="car_plate_text_ar"
                                                   id="car_plate_text_ar"
                                                   class="plate-input plate-text-ar"
                                                   placeholder="أ ب ج"
                                                   value="{{ old('car_plate_text_ar', '') }}"
                                                   maxlength="5"
                                                   pattern="[أ-ي\s]{1,5}"
                                                   autocomplete="off"
                                                   required
                                                   data-plate-part="text-ar">
                                            <span class="plate-label">أحرف</span>
                                        </div>
                                    </div>
                                    @if($errors->has('car_plate_number_ar') || $errors->has('car_plate_text_ar'))
                                        <div class="invalid-feedback d-block mt-2">
                                            {{ $errors->first('car_plate_number_ar') ?: $errors->first('car_plate_text_ar') }}
                                        </div>
                                    @endif
                                    <small class="form-text text-muted d-block mt-2">
                                        <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 16 16" aria-hidden="true">
                                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
                                            <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
                                        </svg>
                                        مثال: ١٢٣٤ - أ ب ج
                                    </small>
                                </div>
                            </fieldset>
                        </div>

                        <div class="form-row">
                            {{-- Vehicle Model --}}
                            <div class="form-group">
                                <label class="form-label required" for="vehicle_model">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M5 17h14v-5H5v5zM3 10l2-4h14l2 4H3z"></path>
                                    </svg>
                                    موديل المركبة
                                </label>
                                <input type="text" class="form-control" id="vehicle_model" name="vehicle_model"
                                       value="{{ old('vehicle_model', '') }}"
                                       placeholder="مثال: كامري، أكورد، سوناتا" required>
                            </div>

                            {{-- Manufacturing Year --}}
                            <div class="form-group">
                                <label class="form-label required" for="manufacturing_year">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    سنة صنع المركبة
                                </label>
                                <select class="form-control" id="manufacturing_year" name="manufacturing_year" required>
                                    @php
                                        $selectedManufacturingYear = old('manufacturing_year', data_get(session('insuranceRequest'), 'manufacturing_year'));
                                    @endphp
                                    <option value="">اختر السنة</option>
                                    @for ($year = now()->year; $year >= 1990; $year--)
                                        <option value="{{ $year }}" {{ (string) $selectedManufacturingYear === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            {{-- Maintenance Type --}}
                            <div class="form-group">
                                <label class="form-label required" for="maintenance_type">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                                    </svg>
                                    الصيانة
                                </label>
                                <select class="form-control" id="maintenance_type" name="maintenance_type" required>
                                    <option value="">اختر نوع الصيانة</option>
                                    <option value="agency" {{ old('maintenance_type') === 'agency' ? 'selected' : '' }}>الوكالة</option>
                                    <option value="workshop" {{ old('maintenance_type') === 'workshop' ? 'selected' : '' }}>الورشة</option>
                                </select>
                            </div>

                            {{-- Approximate Price --}}
                            <div class="form-group">
                                <label class="form-label required" for="approximate_price">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <line x1="12" y1="1" x2="12" y2="23"></line>
                                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                    </svg>
                                    السعر التقريبي للمركبة
                                </label>
                                <div class="input-with-icon">
                                    <input type="number" class="form-control" id="approximate_price" name="approximate_price"
                                           value="{{ old('approximate_price', '') }}"
                                           min="1000" 
                                           max="99999999" 
                                           step="1000" 
                                           required>
                                    <span class="input-suffix">ريال</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            {{-- Additional Driver --}}
                            <div class="form-group">
                                <label class="form-label" for="has_additional_driver">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    هل تريد إضافة سائق إضافي؟ (اختياري)
                                </label>
                                <select class="form-control" id="has_additional_driver" name="has_additional_driver">
                                    <option value="no" {{ old('has_additional_driver', 'no') === 'no' ? 'selected' : '' }}>لا</option>
                                    <option value="yes" {{ old('has_additional_driver') === 'yes' ? 'selected' : '' }}>نعم</option>
                                </select>
                            </div>
                        </div>

                        {{-- Additional Driver Form (Hidden by default) --}}
                        <div id="additionalDriverSection" style="display: none;">
                            <div class="additional-driver-section">
                                <h4 style="color: #146394; font-weight: 700; margin-bottom: 20px; font-size: 1.1rem;">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px; vertical-align: middle; margin-left: 8px;">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="8.5" cy="7" r="4"></circle>
                                        <line x1="20" y1="8" x2="20" y2="14"></line>
                                        <line x1="23" y1="11" x2="17" y2="11"></line>
                                    </svg>
                                    بيانات السائق الإضافي
                                </h4>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label" for="driver_name">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="12" cy="7" r="4"></circle>
                                            </svg>
                                            اسم السائق
                                        </label>
                                        <input type="text" class="form-control" id="driver_name" name="driver_name"
                                               value="{{ old('driver_name', '') }}" placeholder="أدخل اسم السائق الإضافي">
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label" for="driver_identity_number">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                                <line x1="1" y1="10" x2="23" y2="10"></line>
                                            </svg>
                                            رقم هوية السائق
                                        </label>
                                        <input type="text" class="form-control" id="driver_identity_number" name="driver_identity_number"
                                               value="{{ old('driver_identity_number', '') }}"
                                               placeholder="أدخل رقم الهوية" maxlength="10" pattern="[12][0-9]{9}" inputmode="numeric">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label" for="driver_mobile_number">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                                                <line x1="12" y1="18" x2="12.01" y2="18"></line>
                                            </svg>
                                            رقم جوال السائق
                                        </label>
                                        <input type="tel" class="form-control" id="driver_mobile_number" name="driver_mobile_number"
                                               value="{{ old('driver_mobile_number', '') }}"
                                               placeholder="05XXXXXXXX" maxlength="10" pattern="05[0-9]{8}" inputmode="numeric">
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label" for="driver_birth_date">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="12" y1="8" x2="12" y2="16"></line>
                                                <line x1="8" y1="12" x2="16" y2="12"></line>
                                            </svg>
                                            تاريخ ميلاد السائق
                                        </label>
                                        <input type="date" class="form-control" id="driver_birth_date" name="driver_birth_date"
                                               value="{{ old('driver_birth_date', '') }}">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label" for="driver_driving_years">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                            </svg>
                                            سنوات القيادة
                                        </label>
                                        <select class="form-control" id="driver_driving_years" name="driver_driving_years">
                                            <option value="">اختر عدد السنوات</option>
                                            <option value="0-5" {{ old('driver_driving_years') === '0-5' ? 'selected' : '' }}>من 0 إلى 5 سنوات</option>
                                            <option value="6-10" {{ old('driver_driving_years') === '6-10' ? 'selected' : '' }}>من 6 إلى 10 سنوات</option>
                                            <option value="11-15" {{ old('driver_driving_years') === '11-15' ? 'selected' : '' }}>من 11 إلى 15 سنة</option>
                                            <option value="16-20" {{ old('driver_driving_years') === '16-20' ? 'selected' : '' }}>من 16 إلى 20 سنة</option>
                                            <option value="21+" {{ old('driver_driving_years') === '21+' ? 'selected' : '' }}>أكثر من 20 سنة</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label" for="driver_driving_percentage">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <polyline points="12 6 12 12 16 14"></polyline>
                                            </svg>
                                            نسبة القيادة %
                                        </label>
                                        <input type="number" class="form-control" id="driver_driving_percentage" name="driver_driving_percentage"
                                               value="{{ old('driver_driving_percentage', '') }}"
                                               placeholder="أدخل نسبة القيادة" min="1" max="100">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Form Actions --}}
                    <div class="form-actions" style="justify-content: center;">
                        <button type="submit" class="btn-submit" id="submitBtn" style="max-width: 400px;">
                            <span style="position: relative; z-index: 1;">إظهار عروض التأمين</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="position: relative; z-index: 1;">
                                <line x1="19" y1="12" x2="5" y2="12"></line>
                                <polyline points="12 5 5 12 12 19"></polyline>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <!-- End insurance Form -->

    <!-- Loading/Waiting Page -->
    <div id="loadingPage" class="packages-page" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 100%); z-index: 9999; overflow-y: auto; -webkit-overflow-scrolling: touch;">
        <div class="bcare-breadcrumb" style="margin-bottom: 0; min-height: auto;">
            <div class="breadcrumb-content">
                <h1 class="breadcrumb-title" style="color: white; font-size: 2rem; margin-bottom: 0.5rem;">جارٍ البحث عن أفضل العروض</h1>
                <p class="breadcrumb-subtitle" style="color: #ffa500; font-weight: 700; font-size: 1.1rem;">نبحث لك في أكثر من 20 شركة تأمين معتمدة</p>
            </div>
        </div>

        <div class="container" style="padding-top: 20px; padding-bottom: 40px;">
            <div style="max-width: 700px; margin: 0 auto; text-align: center; padding: 0 15px;">
                <!-- Modern Circular Progress -->
                <div class="loading-animation" style="margin-bottom: 40px; position: relative;">
                    <svg width="180" height="180" viewBox="0 0 180 180" style="margin: 0 auto; max-width: 100%;">
                        <!-- Background Circle -->
                        <circle cx="90" cy="90" r="75" fill="none" stroke="#e5e7eb" stroke-width="10"/>
                        
                        <!-- Rotating Progress Circle -->
                        <g style="animation: rotateWheel 2s linear infinite; transform-origin: center;">
                            <circle cx="90" cy="90" r="75" fill="none" stroke="url(#progressGrad)" stroke-width="10" 
                                    stroke-dasharray="120 351" stroke-linecap="round"
                                    style="transform: rotate(-90deg); transform-origin: center;"/>
                        </g>
                        
                        <!-- Progress Fill Circle (slower) -->
                        <circle cx="90" cy="90" r="75" fill="none" stroke="url(#progressGrad2)" stroke-width="10" 
                                stroke-dasharray="471" stroke-dashoffset="471" stroke-linecap="round"
                                style="transform: rotate(-90deg); transform-origin: center; opacity: 0.3; animation: progressFill 10s linear forwards;">
                            <animate attributeName="stroke-dashoffset" from="471" to="0" dur="10s" fill="freeze"/>
                        </circle>
                        
                        <!-- Inner Glow Circle -->
                        <circle cx="90" cy="90" r="65" fill="url(#innerGrad)" opacity="0.1"/>
                        
                        <!-- Logo Background -->
                        <circle cx="90" cy="90" r="55" fill="white" filter="url(#shadow)"/>
                        
                        <!-- Logo Image (Fixed, not rotating) - Circular Clipped -->
                        <defs>
                            <clipPath id="circleClip">
                                <circle cx="90" cy="90" r="50"/>
                            </clipPath>
                        </defs>
                        <image href="{{ asset('style_files/frontend/img/icon/icon-7.png') }}" 
                               x="40" y="40" width="100" height="100"
                               clip-path="url(#circleClip)"
                               style="object-fit: cover;"/>
                        
                        <defs>
                            <linearGradient id="progressGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#146394;stop-opacity:1" />
                                <stop offset="50%" style="stop-color:#0284c7;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#0ea5e9;stop-opacity:1" />
                            </linearGradient>
                            <linearGradient id="progressGrad2" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#0ea5e9;stop-opacity:1" />
                                <stop offset="50%" style="stop-color:#0284c7;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#146394;stop-opacity:1" />
                            </linearGradient>
                            <radialGradient id="innerGrad">
                                <stop offset="0%" style="stop-color:#146394;stop-opacity:0.3" />
                                <stop offset="100%" style="stop-color:#146394;stop-opacity:0" />
                            </radialGradient>
                            <filter id="shadow" x="-50%" y="-50%" width="200%" height="200%">
                                <feDropShadow dx="0" dy="4" stdDeviation="8" flood-opacity="0.1"/>
                            </filter>
                        </defs>
                    </svg>
                    
                    <!-- Counter Below Circle -->
                    <div style="margin-top: 20px; text-align: center;">
                        <div style="display: inline-flex; align-items: center; gap: 8px; background: white; padding: 12px 24px; border-radius: 50px; box-shadow: 0 4px 16px rgba(0,0,0,0.1);">
                            <span id="countdown" style="font-size: 1.8rem; font-weight: 800; color: #146394; font-family: Cairo, sans-serif; line-height: 1;">10</span>
                            <span style="font-size: 1rem; font-weight: 600; color: #6b7280;">ثانية</span>
                        </div>
                    </div>
                    
                    <!-- Floating Icons Animation -->
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); pointer-events: none;">
                        <div style="position: absolute; animation: float1 3s ease-in-out infinite;">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="#ff8c00" opacity="0.4" style="filter: blur(0.5px);">
                                <path d="M12 2L2 7L12 12L22 7L12 2Z"/>
                            </svg>
                        </div>
                        <div style="position: absolute; animation: float2 3.5s ease-in-out infinite;">
                            <svg width="25" height="25" viewBox="0 0 24 24" fill="#146394" opacity="0.3" style="filter: blur(0.5px);">
                                <circle cx="12" cy="12" r="10"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Modern Progress Steps -->
                <div style="background: white; padding: 35px 30px; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.08); margin-bottom: 35px;">
                    <div class="loading-step active" id="step1" style="display: flex; align-items: center; gap: 18px; padding: 18px; margin-bottom: 18px; background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-radius: 14px; border-right: 4px solid #146394; transition: all 0.5s;">
                        <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #146394 0%, #0284c7 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 12px rgba(20, 99, 148, 0.3);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </div>
                        <div style="text-align: right; flex: 1;">
                            <div style="font-weight: 800; color: #146394; margin-bottom: 5px; font-size: 1.05rem;">مراجعة البيانات المدخلة</div>
                            <div style="font-size: 0.9rem; color: #0284c7; font-weight: 600;">✓ تم بنجاح</div>
                        </div>
                    </div>

                    <div class="loading-step" id="step2" style="display: flex; align-items: center; gap: 18px; padding: 18px; margin-bottom: 18px; background: #fef3c7; border-radius: 14px; border-right: 4px solid #f59e0b; opacity: 1; transition: all 0.5s;">
                        <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);">
                            <div style="width: 24px; height: 24px; border: 4px solid white; border-top-color: transparent; border-radius: 50%; animation: spin 0.8s linear infinite;"></div>
                        </div>
                        <div style="text-align: right; flex: 1;">
                            <div style="font-weight: 800; color: #d97706; margin-bottom: 5px; font-size: 1.05rem;">الاتصال بشركات التأمين</div>
                            <div style="font-size: 0.9rem; color: #f59e0b; font-weight: 600;">⏳ جارٍ المعالجة...</div>
                        </div>
                    </div>

                    <div class="loading-step" id="step3" style="display: flex; align-items: center; gap: 18px; padding: 18px; background: #f3f4f6; border-radius: 14px; border-right: 4px solid #d1d5db; opacity: 0.6; transition: all 0.5s;">
                        <div style="width: 50px; height: 50px; background: #e5e7eb; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2">
                                <path d="M9 11l3 3L22 4"></path>
                                <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"></path>
                            </svg>
                        </div>
                        <div style="text-align: right; flex: 1;">
                            <div style="font-weight: 800; color: #6b7280; margin-bottom: 5px; font-size: 1.05rem;">مقارنة العروض المتاحة</div>
                            <div style="font-size: 0.9rem; color: #9ca3af; font-weight: 600;">⏱️ في الانتظار...</div>
                        </div>
                    </div>
                </div>

                <!-- Enhanced Tips Card -->
                <div style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); padding: 25px; border-radius: 16px; border: 2px solid #fbbf24; position: relative; overflow: hidden;">
                    <div style="position: absolute; top: -20px; left: -20px; width: 100px; height: 100px; background: radial-gradient(circle, rgba(251,191,36,0.2) 0%, transparent 70%); border-radius: 50%;"></div>
                    <div style="display: flex; align-items: start; gap: 15px; text-align: right; position: relative; z-index: 1;">
                        <div style="width: 45px; height: 45px; background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div style="color: #92400e; font-size: 0.98rem; line-height: 1.7; font-weight: 500;">
                                نحن نبحث في قاعدة بيانات تضم <strong style="color: #d97706;">أكثر من 20 شركة تأمين معتمدة</strong> لنوفر لك أفضل الأسعار والتغطيات المناسبة لاحتياجاتك. متوسط الوفر يصل إلى <strong style="color: #d97706;">25%</strong> عند المقارنة!
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <style>
            /* Full Screen Overlay */
            #loadingPage {
                backdrop-filter: blur(10px);
            }
            
            #loadingPage .bcare-breadcrumb {
                padding: 30px 20px;
            }
            
            @keyframes bounce {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-15px); }
            }
            
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            
            @keyframes rotateWheel {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            
            @keyframes progressFill {
                from { stroke-dashoffset: 471; opacity: 0.3; }
                to { stroke-dashoffset: 0; opacity: 0.6; }
            }
            
            @keyframes progress {
                from { stroke-dashoffset: 471; }
                to { stroke-dashoffset: 0; }
            }
            
            @keyframes float1 {
                0%, 100% { transform: translate(-80px, -80px) scale(1); opacity: 0.4; }
                50% { transform: translate(-100px, -60px) scale(1.2); opacity: 0.2; }
            }
            
            @keyframes float2 {
                0%, 100% { transform: translate(90px, 70px) scale(1); opacity: 0.3; }
                50% { transform: translate(110px, 50px) scale(1.3); opacity: 0.1; }
            }
            
            /* Mobile Responsive Styles */
            @media (max-width: 768px) {
                #loadingPage .bcare-breadcrumb {
                    padding: 20px 15px;
                }
                
                #loadingPage .breadcrumb-title {
                    font-size: 1.5rem !important;
                }
                
                #loadingPage .breadcrumb-subtitle {
                    font-size: 0.95rem !important;
                }
                
                #loadingPage .breadcrumb-icon svg {
                    width: 60px !important;
                    height: 60px !important;
                }
                
                #loadingPage .loading-animation svg {
                    width: 150px !important;
                    height: 150px !important;
                }
                
                #loadingPage .loading-step {
                    padding: 14px !important;
                    gap: 14px !important;
                    margin-bottom: 14px !important;
                }
                
                #loadingPage .loading-step > div:first-child {
                    width: 42px !important;
                    height: 42px !important;
                }
                
                #loadingPage .loading-step > div:first-child svg {
                    width: 20px !important;
                    height: 20px !important;
                }
                
                #loadingPage .loading-step > div:first-child div {
                    width: 20px !important;
                    height: 20px !important;
                }
                
                #loadingPage .loading-step > div:last-child > div:first-child {
                    font-size: 0.95rem !important;
                }
                
                #loadingPage .loading-step > div:last-child > div:last-child {
                    font-size: 0.85rem !important;
                }
                
                #loadingPage > .container > div {
                    max-width: 100% !important;
                    padding: 0 10px !important;
                }
                
                #loadingPage > .container > div > div:nth-child(2) {
                    padding: 25px 20px !important;
                    margin-bottom: 25px !important;
                }
                
                #loadingPage > .container > div > div:last-child {
                    padding: 18px !important;
                }
                
                #loadingPage > .container > div > div:last-child > div {
                    gap: 10px !important;
                }
                
                #loadingPage > .container > div > div:last-child svg {
                    width: 20px !important;
                    height: 20px !important;
                }
                
                #loadingPage > .container > div > div:last-child div:last-child > div:first-child {
                    font-size: 1rem !important;
                    margin-bottom: 6px !important;
                }
                
                #loadingPage > .container > div > div:last-child div:last-child > div:last-child {
                    font-size: 0.88rem !important;
                }
            }
            
            @media (max-width: 576px) {
                #loadingPage .bcare-breadcrumb {
                    padding: 15px 10px;
                }
                
                #loadingPage .breadcrumb-title {
                    font-size: 1.3rem !important;
                    margin-bottom: 0.3rem !important;
                }
                
                #loadingPage .breadcrumb-subtitle {
                    font-size: 0.85rem !important;
                }
                
                #loadingPage .breadcrumb-icon svg {
                    width: 50px !important;
                    height: 50px !important;
                }
                
                #loadingPage .loading-animation {
                    margin-bottom: 30px !important;
                }
                
                #loadingPage .loading-animation svg {
                    width: 130px !important;
                    height: 130px !important;
                }
                
                #loadingPage .loading-animation svg circle[r="75"] {
                    r: 60 !important;
                }
                
                #loadingPage .loading-animation svg circle[r="65"] {
                    r: 52 !important;
                }
                
                #loadingPage .loading-animation svg circle[r="55"] {
                    r: 45 !important;
                }
                
                #loadingPage .loading-animation svg text:first-of-type {
                    font-size: 36px !important;
                }
                
                #loadingPage .loading-animation svg text:last-of-type {
                    font-size: 12px !important;
                }
                
                #loadingPage .loading-step {
                    padding: 12px !important;
                    gap: 12px !important;
                    margin-bottom: 12px !important;
                    border-radius: 12px !important;
                }
                
                #loadingPage .loading-step > div:first-child {
                    width: 38px !important;
                    height: 38px !important;
                }
                
                #loadingPage .loading-step > div:last-child > div:first-child {
                    font-size: 0.9rem !important;
                }
                
                #loadingPage .loading-step > div:last-child > div:last-child {
                    font-size: 0.8rem !important;
                }
                
                #loadingPage > .container > div > div:nth-child(2) {
                    padding: 20px 15px !important;
                    margin-bottom: 20px !important;
                    border-radius: 16px !important;
                }
                
                #loadingPage > .container > div > div:last-child {
                    padding: 15px !important;
                    border-radius: 14px !important;
                }
                
                #loadingPage > .container > div > div:last-child > div > div:first-child {
                    width: 38px !important;
                    height: 38px !important;
                }
                
                #loadingPage > .container > div > div:last-child div:last-child > div:first-child {
                    font-size: 0.95rem !important;
                }
                
                #loadingPage > .container > div > div:last-child div:last-child > div:last-child {
                    font-size: 0.82rem !important;
                }
            }
            
            @media (max-width: 420px) {
                #loadingPage .breadcrumb-title {
                    font-size: 1.15rem !important;
                }
                
                #loadingPage .breadcrumb-subtitle {
                    font-size: 0.78rem !important;
                }
                
                #loadingPage .loading-animation svg {
                    width: 110px !important;
                    height: 110px !important;
                }
                
                #loadingPage .loading-animation svg circle[r="75"] {
                    r: 50 !important;
                }
                
                #loadingPage .loading-animation svg circle[r="65"] {
                    r: 43 !important;
                }
                
                #loadingPage .loading-animation svg circle[r="55"] {
                    r: 37 !important;
                }
                
                #loadingPage .loading-animation svg text:first-of-type {
                    font-size: 30px !important;
                }
                
                #loadingPage .loading-step {
                    padding: 10px !important;
                    gap: 10px !important;
                }
                
                #loadingPage .loading-step > div:first-child {
                    width: 35px !important;
                    height: 35px !important;
                }
                
                #loadingPage .loading-step > div:last-child > div:first-child {
                    font-size: 0.85rem !important;
                }
                
                #loadingPage .loading-step > div:last-child > div:last-child {
                    font-size: 0.75rem !important;
                }
                
                #loadingPage > .container > div > div:nth-child(2) {
                    padding: 18px 12px !important;
                }
                
                #loadingPage > .container > div > div:last-child {
                    padding: 12px !important;
                }
                
                #loadingPage > .container > div > div:last-child > div > div:first-child {
                    width: 35px !important;
                    height: 35px !important;
                }
                
                #loadingPage > .container > div > div:last-child div:last-child > div:first-child {
                    font-size: 0.88rem !important;
                }
                
                #loadingPage > .container > div > div:last-child div:last-child > div:last-child {
                    font-size: 0.78rem !important;
                    line-height: 1.5 !important;
                }
            }
        </style>
    </div>
    <!-- End Loading Page -->

    <!-- Price Summary Page -->
    <div id="priceSummaryPage" class="packages-page" style="display: none;">
        <div class="bcare-breadcrumb">
            <div class="breadcrumb-content">
                <div class="breadcrumb-icon">
                    <img src="{{ asset('style_files/frontend/img/icon/loader.png') }}" alt="Insurance" style="width: 60px; height: 60px; object-fit: contain;">
                </div>
                <h1 class="breadcrumb-title" style="color: white;">ملخص السعر</h1>
                <p class="breadcrumb-subtitle" style="color: #ff8c00; font-weight: 600;">تفاصيل الباقة المختارة</p>
            </div>
        </div>

        <div class="container">
            <button class="btn-back-packages" onclick="goBackToPackages()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                العودة للباقات
            </button>

            <div style="max-width: 800px; margin: 40px auto;">
                <div class="package-card featured" style="margin-bottom: 30px;">
                    <div class="package-header">
                        <h3 class="package-title" id="selectedPackageTitle">باقة التأمين المميزة</h3>
                    </div>

                    <!-- Price Breakdown -->
                    <div style="background: #f7f9fc; padding: 24px; border-radius: 12px; margin: 20px 0;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 2px dashed #e5e7eb;">
                            <span style="font-weight: 600; color: #4b5563;">سعر الباقة الأساسي</span>
                            <span style="font-weight: 700; color: #146394;" id="basePrice">1,800 ريال</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 16px;">
                            <span style="color: #6b7280;">ضريبة القيمة المضافة (15%)</span>
                            <span style="font-weight: 600; color: #6b7280;" id="vatAmount">270 ريال</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding-top: 16px; border-top: 2px solid #146394;">
                            <span style="font-size: 1.2rem; font-weight: 700; color: #0f2040;">المبلغ الإجمالي</span>
                            <span style="font-size: 1.4rem; font-weight: 800; color: #146394;" id="totalPrice">2,070 ريال</span>
                        </div>
                    </div>

                    <!-- Features Summary -->
                    <div style="background: white; padding: 20px; border-radius: 12px; border: 2px solid #e5e7eb;">
                        <h4 style="color: #0f2040; font-weight: 700; margin-bottom: 16px; font-size: 1.1rem;">المزايا المشمولة:</h4>
                        <ul class="package-features" id="selectedFeatures">
                            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>كل مزايا الباقة الأساسية</li>
                            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>خدمة الطريق 24/7</li>
                            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>سيارة بديلة</li>
                        </ul>
                    </div>

                    <button class="btn-select-package" onclick="proceedToPayment()" style="width: 100%; margin-top: 24px;">
                        متابعة للدفع
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px;">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Page -->
    <div id="paymentPage" class="packages-page" style="display: none;">
        <div class="bcare-breadcrumb">
            <div class="breadcrumb-content">
                <div class="breadcrumb-icon">
                    <img src="{{ asset('style_files/frontend/img/icon/loader.png') }}" alt="Insurance" style="width: 60px; height: 60px; object-fit: contain;">
                </div>
                <h1 class="breadcrumb-title" style="color: white;">بيانات الدفع</h1>
                <p class="breadcrumb-subtitle" style="color: #ff8c00; font-weight: 600;">أدخل معلومات الدفع لإتمام العملية</p>
            </div>
        </div>

        <div class="container">
            <button class="btn-back-packages" onclick="goBackToSummary()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                العودة للملخص
            </button>

            <div style="max-width: 900px; margin: 40px auto; display: grid; grid-template-columns: 1fr 350px; gap: 30px;">
                <!-- Payment Form -->
                <div class="package-card">
                    <h3 style="color: #0f2040; font-weight: 700; margin-bottom: 24px; font-size: 1.3rem;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#146394" stroke-width="2" style="vertical-align: middle; margin-left: 8px;">
                            <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                            <line x1="2" y1="10" x2="22" y2="10"></line>
                        </svg>
                        معلومات البطاقة
                    </h3>

                    <form id="paymentForm">
                        <div style="margin-bottom: 20px;">
                            <label for="cardNumber" style="display: block; font-weight: 600; color: #4b5563; margin-bottom: 8px;">رقم البطاقة</label>
                            <input type="text" placeholder="0000 0000 0000 0000" maxlength="19"
                                   style="width: 100%; padding: 14px; border: 2px solid #e5e7eb; border-radius: 10px; font-size: 1rem; direction: ltr; text-align: left;"
                                   id="cardNumber" name="cardNumber" required>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                            <div>
                                <label for="expiryDate" style="display: block; font-weight: 600; color: #4b5563; margin-bottom: 8px;">تاريخ الانتهاء</label>
                                <input type="text" placeholder="MM/YY" maxlength="5"
                                       style="width: 100%; padding: 14px; border: 2px solid #e5e7eb; border-radius: 10px; font-size: 1rem; direction: ltr; text-align: left;"
                                       id="expiryDate" name="expiryDate" required>
                            </div>
                            <div>
                                <label for="cvv" style="display: block; font-weight: 600; color: #4b5563; margin-bottom: 8px;">CVV</label>
                                <input type="text" placeholder="123" maxlength="3"
                                       style="width: 100%; padding: 14px; border: 2px solid #e5e7eb; border-radius: 10px; font-size: 1rem; direction: ltr; text-align: left;"
                                       id="cvv" name="cvv" required>
                            </div>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label for="cardHolder" style="display: block; font-weight: 600; color: #4b5563; margin-bottom: 8px;">اسم حامل البطاقة</label>
                            <input type="text" placeholder="كما هو مكتوب على البطاقة"
                                   style="width: 100%; padding: 14px; border: 2px solid #e5e7eb; border-radius: 10px; font-size: 1rem;"
                                   id="cardHolder" name="cardHolder" required>
                        </div>                        <div style="background: #f0f9ff; padding: 16px; border-radius: 10px; margin-bottom: 20px; border-right: 4px solid #146394;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#146394" stroke-width="2">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg>
                                <span style="color: #146394; font-weight: 600; font-size: 0.9rem;">جميع معلوماتك محمية بتشفير SSL</span>
                            </div>
                        </div>

                        <button type="submit" class="btn-select-package" style="width: 100%;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 8px;">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                            تأكيد الدفع
                        </button>
                    </form>
                </div>

                <!-- Order Summary Sidebar -->
                <div>
                    <div class="package-card" style="position: sticky; top: 20px;">
                        <h4 style="color: #0f2040; font-weight: 700; margin-bottom: 16px;">ملخص الطلب</h4>

                        <div style="background: #f7f9fc; padding: 16px; border-radius: 10px; margin-bottom: 16px;">
                            <div style="font-weight: 600; color: #146394; margin-bottom: 8px;" id="summaryPackageTitle">باقة التأمين المميزة</div>
                            <div style="font-size: 0.9rem; color: #6b7280;">تغطية شاملة للسيارة</div>
                        </div>

                        <div style="border-top: 2px dashed #e5e7eb; padding-top: 16px; margin-bottom: 16px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                                <span style="color: #6b7280;">سعر الباقة</span>
                                <span style="font-weight: 600;" id="summaryBasePrice">1,800 ريال</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                                <span style="color: #6b7280;">الضريبة (15%)</span>
                                <span style="font-weight: 600;" id="summaryVat">270 ريال</span>
                            </div>
                        </div>

                        <div style="background: #146394; color: white; padding: 16px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 700;">الإجمالي</span>
                            <span style="font-size: 1.5rem; font-weight: 800;" id="summaryTotal">2,070 ريال</span>
                        </div>

                        <div style="margin-top: 16px; padding: 12px; background: #f0fdf4; border-radius: 8px; border-right: 3px solid #22c55e;">
                            <div style="display: flex; align-items: center; gap: 8px; color: #166534; font-size: 0.85rem; font-weight: 600;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                                سارية المفعول لمدة سنة كاملة
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
        // ===== Show / Hide Overlay Loader =====
        function showOverlayLoader() {
            const overlay = document.getElementById("overlay2");
            if (overlay) {
                overlay.style.display = "flex";
                setTimeout(() => overlay.classList.add("active"), 10);
            }
        }

        function hideOverlayLoader() {
            const overlay = document.getElementById("overlay2");
            if (overlay) {
                overlay.classList.remove("active");
                setTimeout(() => overlay.style.display = "none", 300);
            }
        }

        jQuery(function($) {
            // ===== Loading Sequence Function =====
            function startLoadingSequence() {
                let countdown = 10;
                const $countdownElement = $('#countdown');
                
                // Update countdown every second
                const countdownInterval = setInterval(function() {
                    countdown--;
                    $countdownElement.text(countdown);
                    
                    if (countdown <= 0) {
                        clearInterval(countdownInterval);
                    }
                }, 1000);

                // Step 2: After 3 seconds
                setTimeout(function() {
                    $('#step1').removeClass('active').addClass('completed');
                    $('#step1').find('> div:first-child').css('background', '#10b981');
                    
                    $('#step2').removeClass('opacity-50').addClass('active');
                    $('#step2').css('opacity', '1');
                    $('#step2').css('background', '#f0f9ff');
                }, 3000);

                // Step 3: After 6 seconds
                setTimeout(function() {
                    $('#step2').removeClass('active').addClass('completed');
                    $('#step2').find('> div:first-child').css('background', '#10b981');
                    $('#step2').find('> div:first-child > div').replaceWith('<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>');
                    $('#step2').find('div:last-child > div:last-child').text('تم بنجاح');
                    
                    $('#step3').removeClass('opacity-50').addClass('active');
                    $('#step3').css('opacity', '1');
                    $('#step3').css('background', '#f0f9ff');
                    $('#step3').find('div:last-child > div:last-child').text('جارٍ المعالجة...');
                }, 6000);

                // Complete all steps: After 9 seconds
                setTimeout(function() {
                    $('#step3').removeClass('active').addClass('completed');
                    $('#step3').css('background', '#f0fdf4');
                    $('#step3').find('> div:first-child').css('background', '#10b981');
                    $('#step3').find('> div:first-child > div').replaceWith('<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>');
                    $('#step3').find('div:last-child > div:last-child').text('تم بنجاح');
                    
                    // Update main title after all steps complete
                    setTimeout(function() {
                        $('#loadingPage .breadcrumb-subtitle').html('<span style="color: #ff8c00; font-weight: 700; font-size: 18px;">✓ جميع الخطوات مكتملة - جارٍ الانتقال الآن...</span>');
                    }, 500);
                }, 9000);
            }

            // ===== Interactive Step Progress =====
            function updateStepProgress(currentStep) {
                $('.step').each(function(index) {
                    const stepNumber = index + 1;
                    const $step = $(this);
                    const $stepLine = $step.next('.step-line');
                    
                    if (stepNumber < currentStep) {
                        // Completed steps
                        $step.addClass('completed').removeClass('active');
                        $stepLine.addClass('completed').removeClass('active');
                        
                        // Add checkmark if not already present
                        if ($step.find('.step-number svg').length === 0) {
                            $step.find('.step-number').html('<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>');
                        }
                    } else if (stepNumber === currentStep) {
                        // Current active step
                        $step.addClass('active').removeClass('completed');
                        $stepLine.addClass('active').removeClass('completed');
                        $step.find('.step-number').text(stepNumber);
                    } else {
                        // Future steps
                        $step.removeClass('active completed');
                        $stepLine.removeClass('active completed');
                        $step.find('.step-number').text(stepNumber);
                    }
                });
            }

            // Initialize with step 2 (current page)
            updateStepProgress(2);

            // Animate progress on page load
            setTimeout(function() {
                $('.step.completed').each(function(index) {
                    const $step = $(this);
                    setTimeout(function() {
                        $step.css('opacity', '0').animate({opacity: 1}, 400);
                    }, index * 150);
                });
            }, 100);

            // ===== Region & City Data =====
            const citiesByRegion = @json(collect(config('saudi_regions', []))->map(fn ($region) => $region['cities'])->all());

            // ===== Region Change Handler =====
            $('#region').on('change', function() {
                const region = $(this).val();
                const citySelect = $('#city');
                
                // Clear and disable city if no region selected
                if (!region) {
                    citySelect.html('<option value="">اختر المنطقة أولاً</option>').prop('disabled', true);
                    return;
                }
                
                // Enable city select and populate cities
                citySelect.prop('disabled', false);
                citySelect.html('<option value="">اختر المدينة</option>');
                
                const cities = citiesByRegion[region] || [];
                cities.forEach(city => {
                    citySelect.append(`<option value="${city}">${city}</option>`);
                });
            });

            const previousRegion = $('#region').val();
            const previousCity = $('#city').data('selected-city');
            if (previousRegion) {
                $('#region').trigger('change');
                if (previousCity) {
                    $('#city').val(previousCity);
                }
            }

            // ===== Additional Driver Toggle =====
            $('#has_additional_driver').on('change', function() {
                const driverSection = $('#additionalDriverSection');
                const driverInputs = driverSection.find('input, select');
                
                if ($(this).val() === 'yes') {
                    driverSection.slideDown(400);
                    // Make driver fields required
                    driverInputs.each(function() {
                        $(this).attr('required', true).prop('disabled', false);
                    });
                } else {
                    driverSection.slideUp(400);
                    // Remove required and clear values
                    driverInputs.each(function() {
                        $(this).removeAttr('required').val('');
                    });
                }
            });
            $('#has_additional_driver').trigger('change');

            // ===== Insurance Type Radio Change - Remove error when selected =====
            $('input[name="insurance_type"]').on('change', function() {
                const insuranceTypeGroup = $(this).closest('.form-group');
                insuranceTypeGroup.removeClass('is-invalid');
                $('#insurance_type_error').removeClass('show');
            });

            // ===== Remove error class on input change for all fields =====
            $('.form-control, input[type="radio"]').on('input change', function() {
                const fieldId = $(this).attr('id') || $(this).attr('name');
                if (fieldId) {
                    $('#' + fieldId).removeClass('is-invalid');
                    $('#' + fieldId + '_error').removeClass('show');
                }
            });

            // ===== Set minimum date for policy start (today) =====
            const today = new Date().toISOString().split('T')[0];
            $('#policy_start_date').attr('min', today);

            // ===== Set maximum date for birth date (18 years ago) =====
            const maxBirthDate = new Date();
            maxBirthDate.setFullYear(maxBirthDate.getFullYear() - 18);
            $('#birth_date').attr('max', maxBirthDate.toISOString().split('T')[0]);

            // ===== Helper Functions for Error Messages =====
            function showError(fieldId, message) {
                const field = $('#' + fieldId);
                const errorDiv = $('#' + fieldId + '_error');
                
                field.addClass('is-invalid');
                errorDiv.find('span').text(message);
                errorDiv.addClass('show');
            }

            function hideError(fieldId) {
                const field = $('#' + fieldId);
                const errorDiv = $('#' + fieldId + '_error');
                
                field.removeClass('is-invalid');
                errorDiv.removeClass('show');
            }

            function hideAllErrors() {
                $('.error-message').removeClass('show');
                $('.form-control').removeClass('is-invalid');
            }

            // ===== Form Validation =====
            let isFormSubmitting = false;
            
            $('#insuranceForm').on('submit', function(e) {
                console.log('Form submit event triggered');
                console.log('isFormSubmitting flag:', isFormSubmitting);
                
                // If already validated and submitting, allow it
                if (isFormSubmitting) {
                    console.log('Form already validated, allowing submission');
                    return true;
                }
                
                console.log('Preventing default and starting validation...');
                e.preventDefault();
                
                hideAllErrors();
                let isValid = true;
                let firstErrorField = null;

                // Validate full name
                const fullName = ($('#full_name').val() || '').trim();
                if (!fullName) {
                    showError('full_name', 'هذا الحقل مطلوب');
                    isValid = false;
                    if (!firstErrorField) firstErrorField = $('#full_name');
                } else if (!/^[\u0600-\u06FFa-zA-Z\s]+$/.test(fullName)) {
                    showError('full_name', 'الاسم يجب أن يكون بالعربية أو الإنجليزية فقط');
                    isValid = false;
                    if (!firstErrorField) firstErrorField = $('#full_name');
                }

                // Validate identity number
                const identityNumber = ($('[name="identity_number"]').val() || '').trim();
                if (!identityNumber) {
                    showError('identity_number', 'هذا الحقل مطلوب');
                    isValid = false;
                    if (!firstErrorField) firstErrorField = $('[name="identity_number"]');
                } else if (!/^[12][0-9]{9}$/.test(identityNumber)) {
                    showError('identity_number', 'يجب أن يتكون من 10 أرقام ويبدأ بـ 1 أو 2');
                    isValid = false;
                    if (!firstErrorField) firstErrorField = $('[name="identity_number"]');
                }

                // Validate mobile number
                const mobileNumber = ($('#mobile_number').val() || '').trim();
                if (!mobileNumber) {
                    showError('mobile_number', 'هذا الحقل مطلوب');
                    isValid = false;
                    if (!firstErrorField) firstErrorField = $('#mobile_number');
                } else if (!/^05[0-9]{8}$/.test(mobileNumber)) {
                    showError('mobile_number', 'يجب أن يبدأ بـ 05 ويتكون من 10 أرقام');
                    isValid = false;
                    if (!firstErrorField) firstErrorField = $('#mobile_number');
                }

                // Validate birth date
                const birthDate = $('#birth_date').val();
                if (!birthDate) {
                    showError('birth_date', 'هذا الحقل مطلوب');
                    isValid = false;
                    if (!firstErrorField) firstErrorField = $('#birth_date');
                } else {
                    const birthDateObj = new Date(birthDate);
                    const today = new Date();
                    const age = today.getFullYear() - birthDateObj.getFullYear();
                    if (age < 18) {
                        showError('birth_date', 'يجب أن لا يقل العمر عن 18 عاماً');
                        isValid = false;
                        if (!firstErrorField) firstErrorField = $('#birth_date');
                    }
                }

                // Validate region
                const region = $('#region').val();
                if (!region) {
                    showError('region', 'هذا الحقل مطلوب');
                    isValid = false;
                    if (!firstErrorField) firstErrorField = $('#region');
                }

                // Validate city
                const city = $('#city').val();
                if (!city) {
                    showError('city', 'هذا الحقل مطلوب - اختر المنطقة أولاً');
                    isValid = false;
                    if (!firstErrorField) firstErrorField = $('#city');
                }

                // Validate driving years
                const drivingYears = $('#driving_years').val();
                if (!drivingYears) {
                    showError('driving_years', 'هذا الحقل مطلوب');
                    isValid = false;
                    if (!firstErrorField) firstErrorField = $('#driving_years');
                }

                // Validate approximate price
                const approximatePrice = ($('#approximate_price').val() || '').trim();
                if (!approximatePrice) {
                    showError('approximate_price', 'هذا الحقل مطلوب');
                    isValid = false;
                    if (!firstErrorField) firstErrorField = $('#approximate_price');
                } else {
                    const priceValue = parseInt(approximatePrice);
                    if (priceValue < 1000 || priceValue > 99999999) {
                        showError('approximate_price', 'يجب أن يكون بين 1,000 و 99,999,999 ريال');
                        isValid = false;
                        if (!firstErrorField) firstErrorField = $('#approximate_price');
                    }
                }

                // Validate all required select fields
                const requiredSelects = ['usage_category', 'policy_start_date', 'vehicle_type', 'vehicle_model', 'manufacturing_year', 'maintenance_type'];
                requiredSelects.forEach(function(fieldId) {
                    const value = $('#' + fieldId).val();
                    const fieldExists = $('#' + fieldId).length > 0;
                    
                    if (!fieldExists) {
                        console.log('⚠️ MISSING FIELD:', fieldId, '- Element does not exist in DOM');
                        return; // Skip validation if field doesn't exist
                    }
                    
                    if (!value || value === '') {
                        console.log('⚠️ EMPTY FIELD:', fieldId, 'Value:', value);
                        $('#' + fieldId).addClass('is-invalid');
                        if ($('#' + fieldId + '_error').length === 0) {
                            const errorDiv = $('<div class="error-message" id="' + fieldId + '_error"><svg viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12" stroke="white" stroke-width="2"></line><line x1="12" y1="16" x2="12.01" y2="16" stroke="white" stroke-width="2"></line></svg><span>هذا الحقل مطلوب</span></div>');
                            $('#' + fieldId).closest('.form-group').append(errorDiv);
                            setTimeout(() => errorDiv.addClass('show'), 10);
                        } else {
                            $('#' + fieldId + '_error').addClass('show').find('span').text('هذا الحقل مطلوب');
                        }
                        isValid = false;
                        if (!firstErrorField) firstErrorField = $('#' + fieldId);
                    }
                });

                // Validate insurance_type (radio buttons)
                const insuranceType = $('input[name="insurance_type"]:checked').val();
                if (!insuranceType) {
                    console.log('⚠️ EMPTY FIELD: insurance_type - No radio button selected');
                    const insuranceTypeGroup = $('input[name="insurance_type"]').first().closest('.form-group');
                    insuranceTypeGroup.addClass('is-invalid');
                    if ($('#insurance_type_error').length === 0) {
                        const errorDiv = $('<div class="error-message" id="insurance_type_error"><svg viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12" stroke="white" stroke-width="2"></line><line x1="12" y1="16" x2="12.01" y2="16" stroke="white" stroke-width="2"></line></svg><span>يجب اختيار نوع التأمين</span></div>');
                        insuranceTypeGroup.append(errorDiv);
                        setTimeout(() => errorDiv.addClass('show'), 10);
                    } else {
                        $('#insurance_type_error').addClass('show').find('span').text('يجب اختيار نوع التأمين');
                    }
                    isValid = false;
                    if (!firstErrorField) firstErrorField = $('input[name="insurance_type"]').first();
                }

                // Validate additional driver if selected
                if ($('#has_additional_driver').val() === 'yes') {
                    const driverName = ($('#driver_name').val() || '').trim();
                    const driverIdentityNumber = ($('#driver_identity_number').val() || '').trim();
                    const driverMobileNumber = ($('#driver_mobile_number').val() || '').trim();
                    const driverBirthDate = $('#driver_birth_date').val();
                    const driverDrivingYears = $('#driver_driving_years').val();
                    const driverDrivingPercentage = $('#driver_driving_percentage').val();
                    
                    // Validate driver name
                    if (!driverName) {
                        showError('driver_name', 'هذا الحقل مطلوب');
                        isValid = false;
                        if (!firstErrorField) firstErrorField = $('#driver_name');
                    } else if (!/^[\u0600-\u06FFa-zA-Z\s]+$/.test(driverName)) {
                        showError('driver_name', 'الاسم يجب أن يكون بالعربية أو الإنجليزية');
                        isValid = false;
                        if (!firstErrorField) firstErrorField = $('#driver_name');
                    }
                    
                    // Validate driver identity number
                    if (!driverIdentityNumber) {
                        showError('driver_identity_number', 'هذا الحقل مطلوب');
                        isValid = false;
                        if (!firstErrorField) firstErrorField = $('#driver_identity_number');
                    } else if (!/^[12]\d{9}$/.test(driverIdentityNumber)) {
                        showError('driver_identity_number', 'يجب أن يكون 10 أرقام ويبدأ بـ 1 أو 2');
                        isValid = false;
                        if (!firstErrorField) firstErrorField = $('#driver_identity_number');
                    }
                    
                    // Validate driver mobile number
                    if (!driverMobileNumber) {
                        showError('driver_mobile_number', 'هذا الحقل مطلوب');
                        isValid = false;
                        if (!firstErrorField) firstErrorField = $('#driver_mobile_number');
                    } else if (!/^05\d{8}$/.test(driverMobileNumber)) {
                        showError('driver_mobile_number', 'يجب أن يبدأ بـ 05 ويتكون من 10 أرقام');
                        isValid = false;
                        if (!firstErrorField) firstErrorField = $('#driver_mobile_number');
                    }
                    
                    // Validate driver birth date
                    if (!driverBirthDate) {
                        showError('driver_birth_date', 'هذا الحقل مطلوب');
                        isValid = false;
                        if (!firstErrorField) firstErrorField = $('#driver_birth_date');
                    } else {
                        const birthDate = new Date(driverBirthDate);
                        const today = new Date();
                        const age = today.getFullYear() - birthDate.getFullYear();
                        if (age < 18 || age > 80) {
                            showError('driver_birth_date', 'العمر يجب أن يكون بين 18 و 80 سنة');
                            isValid = false;
                            if (!firstErrorField) firstErrorField = $('#driver_birth_date');
                        }
                    }
                    
                    // Validate driver driving years
                    if (!driverDrivingYears) {
                        showError('driver_driving_years', 'هذا الحقل مطلوب');
                        isValid = false;
                        if (!firstErrorField) firstErrorField = $('#driver_driving_years');
                    }
                    
                    // Validate driver driving percentage
                    if (!driverDrivingPercentage) {
                        showError('driver_driving_percentage', 'هذا الحقل مطلوب');
                        isValid = false;
                        if (!firstErrorField) firstErrorField = $('#driver_driving_percentage');
                    } else {
                        const percentage = parseInt(driverDrivingPercentage);
                        if (percentage < 1 || percentage > 100) {
                            showError('driver_driving_percentage', 'النسبة يجب أن تكون بين 1 و 100');
                            isValid = false;
                            if (!firstErrorField) firstErrorField = $('#driver_driving_percentage');
                        }
                    }
                }

                // If validation fails, scroll to first error
                if (!isValid) {
                    console.log('❌ Validation failed!');
                    console.log('All field values:', {
                        fullName: $('#full_name').val(),
                        identityNumber: $('[name="identity_number"]').val(),
                        mobileNumber: $('#mobile_number').val(),
                        region: $('#region').val(),
                        city: $('#city').val(),
                        birthDate: $('#birth_date').val(),
                        drivingYears: $('#driving_years').val(),
                        approximatePrice: $('#approximate_price').val(),
                        insuranceType: $('input[name="insurance_type"]:checked').val(),
                        usageCategory: $('#usage_category').val(),
                        policyStartDate: $('#policy_start_date').val(),
                        vehicleType: $('#vehicle_type').val(),
                        vehicleModel: $('#vehicle_model').val(),
                        manufacturingYear: $('#manufacturing_year').val(),
                        maintenanceType: $('#maintenance_type').val()
                    });
                    if (firstErrorField && firstErrorField.length > 0) {
                        console.log('⚠️ First error field:', firstErrorField.attr('id') || firstErrorField.attr('name'));
                        console.log('⚠️ First error field value:', firstErrorField.val());
                        $('html, body').animate({
                            scrollTop: firstErrorField.offset().top - 100
                        }, 500);
                        firstErrorField.focus();
                    }
                    // Re-enable button
                    $('#submitBtn').prop('disabled', false).html('<span style="position: relative; z-index: 1;">إظهار عروض التأمين</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="position: relative; z-index: 1;"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 5 5 12 12 19"></polyline></svg>');
                    return false;
                }

                // All validations passed - show loading page
                console.log('✅ Validation passed! Starting loading sequence...');
                const $submitBtn = $('#submitBtn');
                $submitBtn.prop('disabled', true);
                $submitBtn.html('<span style="position: relative; z-index: 1;">جارٍ التحميل...</span><svg style="animation: spin 1s linear infinite; position: relative; z-index: 1;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" stroke-opacity="0.25"/><path d="M12 2a10 10 0 0 1 0 20" stroke-linecap="round"/></svg>');
                
                // Scroll to top smoothly
                $('html, body').animate({ scrollTop: 0 }, 300);
                
                // Hide form and show loading page
                setTimeout(function() {
                    $('#insuranceFormSection').fadeOut(300, function() {
                        $('#loadingPage').fadeIn(300);
                        startLoadingSequence();
                        
                        // After 10 seconds, submit the form
                        setTimeout(function() {
                            // Add loading indicator before redirect
                            $('#loadingPage').find('.breadcrumb-subtitle').html('<span style="color: #ff8c00; font-weight: 700;">جارٍ الانتقال لعروض التأمين...</span>');
                            
                            // Debug logging
                            console.log('About to submit form...');
                            console.log('Form action:', $('#insuranceForm').attr('action'));
                            console.log('Form method:', $('#insuranceForm').attr('method'));
                            
                            // Actually submit the form now
                            isFormSubmitting = true;
                            console.log('Submitting form now...');
                            $('#insuranceForm')[0].submit();
                        }, 10000);
                    });
                }, 300);
                
                return false; // Prevent default submission
            });

            // ===== Input Formatting =====
            // Format mobile number input (numbers only)
            $('#mobile_number').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');
                if (value.length > 10) {
                    value = value.substring(0, 10);
                }
                $(this).val(value);
            });

            // Format identity number input (numbers only, 10 digits, starts with 1 or 2)
            $('#identity_number').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');
                if (value.length > 10) {
                    value = value.substring(0, 10);
                }
                $(this).val(value);
            });

            // Format driver identity number input (numbers only)
            $('#driver_identity_number').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');
                if (value.length > 10) {
                    value = value.substring(0, 10);
                }
                $(this).val(value);
            });
            
            // Format driver mobile number input (numbers only)
            $('#driver_mobile_number').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');
                if (value.length > 10) {
                    value = value.substring(0, 10);
                }
                $(this).val(value);
            });

            // Format approximate price with thousands separator
            $('#approximate_price').on('blur', function() {
                const value = $(this).val();
                if (value) {
                    const formatted = parseInt(value).toLocaleString('ar-SA');
                    // Store the actual value, display formatted
                    $(this).data('raw-value', value);
                }
            });

            $('#approximate_price').on('focus', function() {
                const rawValue = $(this).data('raw-value');
                if (rawValue) {
                    $(this).val(rawValue);
                }
            });

            // Real-time validation feedback
            $('#mobile_number').on('blur', function() {
                const value = $(this).val();
                if (value && !/^05[0-9]{8}$/.test(value)) {
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            // Remove errors on input change
            $('input, select').on('input change', function() {
                const fieldId = $(this).attr('id');
                if (fieldId) {
                    hideError(fieldId);
                }
            });

            // Real-time validation on blur
            $('#full_name').on('blur', function() {
                const value = $(this).val().trim();
                if (!value) {
                    showError('full_name', 'هذا الحقل مطلوب');
                } else if (!/^[\u0600-\u06FFa-zA-Z\s]+$/.test(value)) {
                    showError('full_name', 'الاسم يجب أن يكون بالعربية أو الإنجليزية فقط');
                } else {
                    hideError('full_name');
                }
            });

            $('#identity_number').on('blur', function() {
                const value = $(this).val().trim();
                if (!value) {
                    showError('identity_number', 'هذا الحقل مطلوب');
                } else if (!/^[12][0-9]{9}$/.test(value)) {
                    showError('identity_number', 'يجب أن يتكون من 10 أرقام ويبدأ بـ 1 أو 2');
                } else {
                    hideError('identity_number');
                }
            });

            $('#mobile_number').on('blur', function() {
                const value = $(this).val().trim();
                if (!value) {
                    showError('mobile_number', 'هذا الحقل مطلوب');
                } else if (!/^05[0-9]{8}$/.test(value)) {
                    showError('mobile_number', 'يجب أن يبدأ بـ 05 ويتكون من 10 أرقام');
                } else {
                    hideError('mobile_number');
                }
            });

            $('#birth_date').on('blur', function() {
                const value = $(this).val();
                if (!value) {
                    showError('birth_date', 'هذا الحقل مطلوب');
                } else {
                    const birthDateObj = new Date(value);
                    const today = new Date();
                    const age = today.getFullYear() - birthDateObj.getFullYear();
                    if (age < 18) {
                        showError('birth_date', 'يجب أن لا يقل العمر عن 18 عاماً');
                    } else {
                        hideError('birth_date');
                    }
                }
            });

            $('#approximate_price').on('blur', function() {
                const value = $(this).val().trim();
                if (!value) {
                    showError('approximate_price', 'هذا الحقل مطلوب');
                } else {
                    const priceValue = parseInt(value);
                    if (priceValue < 1000 || priceValue > 99999999) {
                        showError('approximate_price', 'يجب أن يكون بين 1,000 و 99,999,999 ريال');
                    } else {
                        hideError('approximate_price');
                    }
                }
            });
        });

        // Back to form function
        function goBackToForm() {
            $('#packagesPage').fadeOut(300);
            setTimeout(function() {
                $('section.bc-skin').fadeIn(500);
                window.scrollTo({top: 0, behavior: 'smooth'});
            }, 300);
        }

        // Store selected package data
        let selectedPackage = {
            name: '',
            price: 0,
            features: []
        };

        // Package selection with loader
        $(document).on('click', '.btn-select-package', function() {
            const packageType = $(this).data('package');
            const packagePrice = $(this).data('price');

            if (!packageType || !packagePrice) return; // Skip if no data attributes

            // Store package data
            selectedPackage.price = packagePrice;
            const vat = Math.round(packagePrice * 0.15);
            const total = packagePrice + vat;

            // Get package details
            const packageCard = $(this).closest('.package-card');
            selectedPackage.name = packageCard.find('.package-title').text();
            selectedPackage.features = [];
            packageCard.find('.package-features li').each(function() {
                selectedPackage.features.push($(this).text());
            });

            // Show loader
            showOverlayLoader();

            // After 2 seconds, show price summary
            setTimeout(function() {
                hideOverlayLoader();

                // Hide packages, show summary
                $('#packagesPage').fadeOut(300);
                setTimeout(function() {
                    // Update summary page
                    $('#selectedPackageTitle').text(selectedPackage.name);
                    $('#basePrice').text(packagePrice.toLocaleString() + ' ريال');
                    $('#vatAmount').text(vat.toLocaleString() + ' ريال');
                    $('#totalPrice').text(total.toLocaleString() + ' ريال');

                    // Update features
                    let featuresHTML = '';
                    selectedPackage.features.forEach(feature => {
                        featuresHTML += `<li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>${feature}</li>`;
                    });
                    $('#selectedFeatures').html(featuresHTML);

                    $('#priceSummaryPage').fadeIn(500);
                    window.scrollTo({top: 0, behavior: 'smooth'});
                }, 300);
            }, 2000);
        });

        // Navigate back to packages
        function goBackToPackages() {
            $('#priceSummaryPage').fadeOut(300);
            setTimeout(function() {
                $('#packagesPage').fadeIn(500);
                window.scrollTo({top: 0, behavior: 'smooth'});
            }, 300);
        }

        // Proceed to payment
        function proceedToPayment() {
            showOverlayLoader();

            setTimeout(function() {
                hideOverlayLoader();

                const vat = Math.round(selectedPackage.price * 0.15);
                const total = selectedPackage.price + vat;

                // Update payment page summary
                $('#summaryPackageTitle').text(selectedPackage.name);
                $('#summaryBasePrice').text(selectedPackage.price.toLocaleString() + ' ريال');
                $('#summaryVat').text(vat.toLocaleString() + ' ريال');
                $('#summaryTotal').text(total.toLocaleString() + ' ريال');

                $('#priceSummaryPage').fadeOut(300);
                setTimeout(function() {
                    $('#paymentPage').fadeIn(500);
                    window.scrollTo({top: 0, behavior: 'smooth'});
                }, 300);
            }, 1500);
        }

        // Navigate back to summary
        function goBackToSummary() {
            $('#paymentPage').fadeOut(300);
            setTimeout(function() {
                $('#priceSummaryPage').fadeIn(500);
                window.scrollTo({top: 0, behavior: 'smooth'});
            }, 300);
        }

        // Handle payment form submission
        $('#paymentForm').on('submit', function(e) {
            e.preventDefault();

            showOverlayLoader();

            setTimeout(function() {
                hideOverlayLoader();

                Swal.fire({
                    icon: 'success',
                    title: 'تم الدفع بنجاح!',
                    text: 'تم تأكيد طلب التأمين وسيتم إرسال الوثيقة إلى بريدك الإلكتروني',
                    confirmButtonText: 'حسناً',
                    confirmButtonColor: '#146394'
                }).then(() => {
                    // Redirect or refresh
                    window.location.reload();
                });
            }, 3000);
        });

        // Format card number input
        $('#cardNumber').on('input', function() {
            let value = $(this).val().replace(/\s/g, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            $(this).val(formattedValue);
        });

        // Format expiry date
        $('#expiryDate').on('input', function() {
            let value = $(this).val().replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.slice(0, 2) + '/' + value.slice(2, 4);
            }
            $(this).val(value);
        });

        // Only numbers for CVV
        $('#cvv').on('input', function() {
            $(this).val($(this).val().replace(/\D/g, ''));
        });

        // $(document).ready(function() {
        //     // Function to generate captcha
        //     // function generateCaptcha(form) {
        //     //     var canvas = form.find(".captcha")[0];
        //     //     var context = canvas.getContext("2d");
        //     //     var characters = "0123456789";
        //     //     var captchaCode = "";

        //     //     context.clearRect(0, 0, canvas.width, canvas.height);

        //     //     for (var i = 0; i < 4; i++) {
        //     //         var character = characters.charAt(Math.floor(Math.random() * characters.length));
        //     //         captchaCode += character;

        //     //         context.font = (20 + Math.random() * 10) + "px Arial";
        //     //         context.textAlign = "center";
        //     //         context.textBaseline = "middle";
        //     //         context.fillStyle = "rgb(" + Math.floor(Math.random() * 256) + "," + Math.floor(Math.random() * 256) +
        //     //             "," + Math.floor(Math.random() * 256) + ")";

        //     //         var angle = -45 + Math.random() * 90;
        //     //         context.translate(20 + i * 30, canvas.height / 2);
        //     //         context.rotate(angle * Math.PI / 180);
        //     //         context.fillText(character, 0, 0);
        //     //         context.rotate(-1 * angle * Math.PI / 180);
        //     //         context.translate(-(20 + i * 30), -1 * canvas.height / 2);
        //     //     }

        //     //     sessionStorage.setItem("captchaCode_" + form.attr("id"), captchaCode);
        //     // }

        //     // Generate captcha for each form on page load
        //     // $(".captcha-form").each(function() {
        //     //     generateCaptcha($(this));
        //     // });

        //     // Handle form submission
        //     // $(".captcha-form").on("submit", function(event) {
        //     //     var form = $(this);
        //     //     var captchaInput = form.find(".captcha-input").val();
        //     //     var captchaCode = sessionStorage.getItem("captchaCode_" + form.attr("id"));

        //     //     if (captchaInput !== captchaCode) {
        //     //         // If captcha is incorrect, show SweetAlert error message
        //     //         event.preventDefault(); // Prevent default form submission
        //     //         Swal.fire({
        //     //             icon: 'error',
        //     //             title: 'Invalid Captcha',
        //     //             text: 'Please try again.',
        //     //         }).then(function() {
        //     //             generateCaptcha(form);
        //     //             form.find(".captcha-input").val("");
        //     //         });
        //     //     }
        //     // });

        //     // Handle captcha refresh button click
        //     // $(".refresh-captcha").on("click", function() {
        //     //     var form = $(this).closest("form");
        //     //     generateCaptcha(form);
        //     //     form.find(".captcha-input").val("");
        //     // });
        // });
</script>
@endpush

@push('styles')
<style>
    :root {
        --bcare-tab-blue: var(--bcare-primary, #146394);
        --bcare-tab-blue-hover: var(--bcare-primary-dark, #0c4a6e);
        --bcare-tab-yellow: #FFB800;
        --tab-h: 64px;
        --tab-ico: 22px;
        --tab-gap: 28px;
    }

    .rtl {
        direction: rtl;
    }

    .bcare-head {
        background: transparent;
        padding-top: 1rem;
    }

    .bcare-tabs-wrap {
        max-width: 1280px;
        margin-inline: auto;
        border-radius: 16px;
        position: relative;
    }

    .bcare-tabs {
        list-style: none;
        margin: 0;
        padding: 0 48px;
        display: flex;
        align-items: flex-end;
        gap: 6px;
        background: transparent;
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
    }

    .tab-item {
        border-top-left-radius: 14px;
        border-top-right-radius: 14px;
    }

    .tab-link {
        display: flex;
        align-items: center;
        gap: 10px;
        height: var(--tab-h);
        padding: 0 var(--tab-gap);
        color: #fff;
        text-decoration: none;
        position: relative;
        border-top-left-radius: 14px;
        border-top-right-radius: 14px;
        transition: background .2s ease, color .2s ease, transform .15s ease;
        background: var(--bcare-tab-blue);
    }

    .tab-link:hover {
        background: var(--bcare-tab-blue-hover);
    }

    .tab-ico {
        width: var(--tab-ico);
        height: var(--tab-ico);
        fill: #fff;
        flex: 0 0 var(--tab-ico);
    }

    .tab-text {
        margin: 0;
        font-size: 14px;
        font-weight: 700;
        color: #fff;
        white-space: nowrap;
    }

    /* Active Tab */
    .active-tab .tab-link {
        transform: translateY(-8px);
        background: var(--bcare-tab-blue);
    }

    .active-tab .tab-link::after {
        content: "";
        position: absolute;
        inset-inline: 14px;
        bottom: -8px;
        height: 4px;
        background: var(--bcare-tab-yellow);
        border-radius: 4px;
    }

    /* Tabs Divider */
    .tabs-divider {
        height: 35px;
        background: #EBEBEB;
        border-bottom-left-radius: 16px;
        border-bottom-right-radius: 16px;
    }

    /* ===== Bcare Modern Breadcrumb ===== */
    .bcare-breadcrumb {
        background: linear-gradient(135deg, #146394 0%, #0f4570 100%);
        padding: 3rem 0 2.5rem;
        position: relative;
        overflow: hidden;
    }

    .bcare-breadcrumb::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background:
            radial-gradient(circle at 20% 50%, rgba(20, 99, 148, 0.15) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(20, 99, 148, 0.15) 0%, transparent 50%);
    }

    .breadcrumb-content {
        text-align: center;
        position: relative;
        z-index: 1;
    }

    .breadcrumb-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 70px;
        height: 70px;
        background: rgba(20, 99, 148, 0.15);
        border-radius: 50%;
        margin-bottom: 1.25rem;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(20, 99, 148, 0.2);
    }

    .breadcrumb-icon svg {
        color: var(--bcare-primary);
    }

    .breadcrumb-title {
        color: var(--bcare-gray-900);
        font-size: 2.25rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .breadcrumb-subtitle {
        color: var(--bcare-gray-600);
        font-size: 1.05rem;
        margin: 0;
    }

    /* ===== Modern Form Container ===== */
    .bcare-insurance-form {
        padding: 4rem 0;
        background: var(--bcare-bg-secondary);
    }

    .form-wrapper {
        background: var(--bcare-bg-primary);
        border-radius: var(--bcare-radius-2xl);
        box-shadow: var(--bcare-shadow-xl);
        overflow: hidden;
    }

    /* ===== Step Indicator ===== */
    .form-header {
        background: linear-gradient(135deg, var(--bcare-primary) 0%, var(--bcare-primary-dark) 100%);
        padding: 2.5rem 2rem;
    }

    .step-indicator {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0;
        flex-wrap: wrap;
    }

    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        position: relative;
    }

    .step-number {
        width: 50px;
        height: 50px;
        border-radius: var(--bcare-radius-full);
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid rgba(255, 255, 255, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.2rem;
        color: rgba(255, 255, 255, 0.7);
        transition: all var(--bcare-transition);
    }

    .step.completed .step-number,
    .step.active .step-number {
        background: var(--bcare-bg-primary);
        color: var(--bcare-primary);
        border-color: var(--bcare-bg-primary);
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.3);
    }

    .step.completed .step-number::after {
        content: '✓';
        position: absolute;
    }

    .step-label {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.9rem;
        font-weight: 500;
        white-space: nowrap;
    }

    .step.active .step-label {
        color: var(--bcare-bg-primary);
        font-weight: 600;
    }

    .step-line {
        width: 80px;
        height: 2px;
        background: rgba(255, 255, 255, 0.3);
        margin: 0 1rem;
        align-self: flex-start;
        margin-top: 24px;
    }

    .step-line.active {
        background: var(--bcare-bg-primary);
    }

    /* ===== Form Body ===== */
    .form-body {
        padding: 3rem 2.5rem;
    }

    .form-section {
        margin-bottom: var(--bcare-spacing-2xl);
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: var(--bcare-spacing-sm);
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--bcare-gray-800);
        margin-bottom: var(--bcare-spacing-xl);
        padding-bottom: var(--bcare-spacing-md);
        border-bottom: 2px solid var(--bcare-border-light);
    }

    .section-title svg {
        color: var(--bcare-primary);
    }

    /* ===== Modern Form Group (Using BCare Theme) ===== */
    .form-group.modern {
        position: relative;
    }

    /* Override to use BCare classes */
    .form-group.modern .form-label {
        display: flex;
        align-items: center;
        gap: var(--bcare-spacing-xs);
        font-weight: 600;
        color: var(--bcare-gray-700);
        margin-bottom: var(--bcare-spacing-sm);
        font-size: 0.95rem;
    }

    .form-group.modern .form-label svg {
        color: var(--bcare-primary);
        flex-shrink: 0;
    }

    .form-control.modern-input,
    .form-control.modern-select {
        height: 52px;
        border: 2px solid var(--bcare-border-medium);
        border-radius: var(--bcare-radius-lg);
        padding: 0 1.25rem;
        font-size: 1rem;
        transition: all var(--bcare-transition);
        background: var(--bcare-gray-50);
        font-family: 'Noto Sans Arabic', sans-serif;
    }

    .form-control.modern-input:focus,
    .form-control.modern-select:focus {
        border-color: var(--bcare-primary);
        background: var(--bcare-bg-primary);
        box-shadow: 0 0 0 3px rgba(20, 99, 148, 0.1);
        outline: none;
    }

    .form-control.modern-select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23146394' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: left 1rem center;
        background-size: 20px;
        padding-left: 3rem;
    }

    /* Input with Icon/Suffix */
    .input-with-icon {
        position: relative;
    }

    .input-with-icon .form-control {
        padding-left: 4rem;
    }

    .input-suffix {
        position: absolute;
        left: 1.25rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--bcare-primary);
        font-weight: 600;
        font-size: 0.9rem;
    }

    /* ===== Radio Cards (Using BCare Theme) ===== */
    .radio-group-modern {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: var(--bcare-spacing-md);
    }

    .radio-card {
        cursor: pointer;
        margin: 0;
    }

    .radio-card input[type="radio"] {
        display: none;
    }

    .radio-card-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: var(--bcare-spacing-sm);
        padding: 1.5rem;
        border: 2px solid var(--bcare-border-medium);
        border-radius: var(--bcare-radius-lg);
        background: var(--bcare-gray-50);
        transition: all var(--bcare-transition);
        position: relative;
        min-height: 120px;
        justify-content: center;
    }

    .radio-card-content svg {
        color: var(--bcare-gray-400);
        transition: all var(--bcare-transition);
    }

    .radio-card-content span {
        font-weight: 600;
        color: var(--bcare-gray-700);
        font-size: 1rem;
    }

    .radio-checkmark {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        width: 24px;
        height: 24px;
        border: 2px solid var(--bcare-border-medium);
        border-radius: var(--bcare-radius-full);
        background: var(--bcare-bg-primary);
        transition: all var(--bcare-transition);
    }

    .radio-checkmark::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) scale(0);
        width: 12px;
        height: 12px;
        border-radius: var(--bcare-radius-full);
        background: var(--bcare-bg-primary);
        transition: transform var(--bcare-transition-fast) ease;
    }

    .radio-card input:checked+.radio-card-content {
        border-color: var(--bcare-primary);
        background: var(--bcare-primary-lighter);
    }

    .radio-card input:checked+.radio-card-content svg {
        color: var(--bcare-primary);
    }

    .radio-card input:checked+.radio-card-content .radio-checkmark {
        background: var(--bcare-primary);
        border-color: var(--bcare-primary);
    }

    .radio-card input:checked+.radio-card-content .radio-checkmark::after {
        transform: translate(-50%, -50%) scale(1);
    }

    .radio-card-content:hover {
        border-color: var(--bcare-border-dark);
        transform: translateY(-2px);
        box-shadow: var(--bcare-shadow-md);
    }

    /* ===== Consent Box (Using BCare Theme) ===== */
    .consent-box {
        background: var(--bcare-primary-lighter);
        border: 2px solid var(--bcare-border-light);
        border-radius: var(--bcare-radius-lg);
        padding: 1.5rem;
    }

    .checkbox-modern {
        display: flex;
        align-items: flex-start;
        gap: var(--bcare-spacing-md);
        cursor: pointer;
        margin: 0;
    }

    .checkbox-modern input[type="checkbox"] {
        display: none;
    }

    .checkbox-modern .checkmark {
        flex-shrink: 0;
        width: 24px;
        height: 24px;
        border: 2px solid var(--bcare-border-dark);
        border-radius: var(--bcare-radius-sm);
        background: var(--bcare-bg-primary);
        position: relative;
        transition: all var(--bcare-transition);
    }

    .checkbox-modern .checkmark::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) scale(0);
        width: 14px;
        height: 14px;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3'%3E%3Cpolyline points='20 6 9 17 4 12'%3E%3C/polyline%3E%3C/svg%3E") center/contain no-repeat;
        transition: transform var(--bcare-transition-fast) ease;
    }

    .checkbox-modern input:checked+.checkmark {
        background: var(--bcare-primary);
        border-color: var(--bcare-primary);
    }

    .checkbox-modern input:checked+.checkmark::after {
        transform: translate(-50%, -50%) scale(1);
    }

    .consent-text {
        display: flex;
        align-items: flex-start;
        gap: var(--bcare-spacing-sm);
        line-height: 1.6;
        color: var(--bcare-gray-700);
    }

    .consent-text svg {
        flex-shrink: 0;
        color: var(--bcare-primary);
        margin-top: 0.1rem;
    }

    /* ===== Submit Button (Using BCare Secondary) ===== */
    .btn-submit-modern {
        width: 100%;
        height: 60px;
        background: linear-gradient(135deg, var(--bcare-secondary) 0%, var(--bcare-secondary-dark) 100%);
        border: none;
        border-radius: var(--bcare-radius-lg);
        color: white;
        font-size: 1.1rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: var(--bcare-spacing-sm);
        cursor: pointer;
        transition: all var(--bcare-transition);
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
        font-family: 'Noto Sans Arabic', sans-serif;
    }

    .btn-submit-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 158, 11, 0.5);
        background: linear-gradient(135deg, var(--bcare-secondary-dark) 0%, var(--bcare-secondary-darker) 100%);
    }

    .btn-submit-modern:active {
        transform: translateY(0);
    }

    .btn-icon {
        transition: transform var(--bcare-transition);
    }

    .btn-submit-modern:hover .btn-icon {
        transform: translateX(-4px);
    }

    /* ===== Error Message ===== */
    .error-message {
        display: block;
        color: var(--bcare-error);
        font-size: 0.875rem;
        margin-top: var(--bcare-spacing-xs);
        font-weight: 500;
    }

    /* ===== Responsive Design ===== */
    @media (max-width: 768px) {
        .container {
            padding: 20px 15px;
        }

        .breadcrumb-title {
            font-size: 1.8rem;
        }

        .breadcrumb-nav-small {
            margin: -0.5rem 0 1rem;
        }

        .breadcrumb-list-small {
            justify-content: center;
            font-size: 0.75rem;
        }

        .breadcrumb-link-small {
            font-size: 0.75rem;
            padding: 0.2rem 0.4rem;
        }

        .breadcrumb-item-small.active .breadcrumb-current-small {
            font-size: 0.75rem;
            padding: 0.2rem 0.4rem;
        }

        .step-indicator {
            gap: 0.5rem;
        }

        .step-line {
            width: 40px;
            margin: 0 0.5rem;
        }

        .step-label {
            font-size: 0.75rem;
        }

        .form-body {
            padding: 2rem 1.5rem;
        }

        .form-card {
            padding: 20px;
        }

        .section-title {
            font-size: 1.2rem;
        }

        .radio-group-modern {
            grid-template-columns: 1fr;
        }

        .radio-group-bcare {
            gap: 1.5rem;
        }

        .section-label {
            font-size: 0.95rem;
        }

        .additional-driver-details {
            padding: 1.25rem;
        }
    }

    @media (max-width: 640px) {
        :root {
            --tab-h: 56px;
            --tab-ico: 20px;
            --tab-gap: 16px;
        }

        .bcare-tabs {
            padding: 0 16px;
            justify-content: space-around;
        }

        .tab-text {
            font-size: 13px;
        }

        .active-tab .tab-link {
            transform: translateY(-6px);
        }

        .active-tab .tab-link::after {
            bottom: -6px;
        }

        input[type="date"].form-control {
            padding-left: 3rem;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 576px) {
        .bcare-breadcrumb {
            padding: 2.5rem 0 2rem;
        }

        .breadcrumb-icon {
            width: 60px;
            height: 60px;
        }

        .breadcrumb-title {
            font-size: 1.5rem;
        }

        .breadcrumb-subtitle {
            font-size: 0.95rem;
        }

        .form-header {
            padding: 1.5rem 1rem;
        }

        .step-number {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }

        .step-line {
            margin-top: 19px;
        }

        .form-body {
            padding: 1.5rem 1rem;
        }
    }

    /* High Contrast Mode */
    @media (prefers-contrast: more) {
        .active-tab .tab-link::after {
            height: 5px;
        }
    }

    .bcare-statements-page .form-card {
        border: 1px solid #e5ebf0;
        border-radius: 20px;
        box-shadow: 0 16px 44px rgba(15, 32, 64, 0.08);
    }

    .bcare-statements-page .section-title {
        color: #0f2040;
        border-image: none;
        border-bottom: 2px solid #e8edf2;
    }

    .bcare-statements-page .section-title svg {
        color: #146394;
        stroke: #146394;
        background: rgba(250, 166, 46, 0.16);
    }

    .bcare-statements-page .form-label {
        color: #263b50;
        font-weight: 700;
    }

    .bcare-statements-page .form-control {
        border-color: #d7e0e8;
        border-radius: 12px;
        background-color: #fff;
    }

    .bcare-statements-page .form-control:focus-visible {
        outline: 3px solid rgba(20, 99, 148, 0.24);
        outline-offset: 2px;
    }

    .bcare-statements-page .identity-number-input {
        direction: ltr;
        text-align: center;
        letter-spacing: 0.08em;
        font-variant-numeric: tabular-nums;
    }

    .bcare-statements-page .field-help {
        display: block;
        margin-top: 0.5rem;
        color: #64748b;
        font-size: 0.82rem;
    }

    .bcare-statements-page .insurance-type-fieldset,
    .bcare-statements-page .car-plate-fieldset {
        min-width: 0;
        margin: 0 0 20px;
        padding: 0;
        border: 0;
    }

    .bcare-statements-page .insurance-type-fieldset > legend,
    .bcare-statements-page .car-plate-fieldset > legend {
        float: none;
        width: auto;
        margin-bottom: 0.75rem;
    }

    .bcare-statements-page .insurance-type-options {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .bcare-statements-page .insurance-type-option {
        position: relative;
        display: flex;
        min-width: 0;
        margin: 0;
        cursor: pointer;
    }

    .bcare-statements-page .insurance-type-input {
        position: absolute;
        inset: 0;
        z-index: 1;
        width: 100%;
        height: 100%;
        margin: 0;
        opacity: 0;
        cursor: pointer;
    }

    .bcare-statements-page .insurance-type-card {
        display: flex;
        width: 100%;
        min-height: 92px;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 1rem;
        border: 1px solid #d7e0e8;
        border-radius: 14px;
        background: #fff;
        transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }

    .bcare-statements-page .insurance-type-indicator {
        position: relative;
        flex: 0 0 20px;
        width: 20px;
        height: 20px;
        margin-top: 2px;
        border: 2px solid #94a3b8;
        border-radius: 50%;
    }

    .bcare-statements-page .insurance-type-input:checked + .insurance-type-card {
        border-color: #146394;
        background: #f2f8fc;
        box-shadow: inset 0 0 0 1px #146394;
    }

    .bcare-statements-page .insurance-type-input:checked + .insurance-type-card .insurance-type-indicator {
        border-color: #146394;
    }

    .bcare-statements-page .insurance-type-input:checked + .insurance-type-card .insurance-type-indicator::after {
        position: absolute;
        inset: 4px;
        border-radius: 50%;
        background: #146394;
        content: "";
    }

    .bcare-statements-page .insurance-type-input:focus-visible + .insurance-type-card {
        outline: 3px solid rgba(20, 99, 148, 0.3);
        outline-offset: 3px;
    }

    .bcare-statements-page .insurance-type-copy {
        display: grid;
        gap: 0.35rem;
        color: #0f2040;
    }

    .bcare-statements-page .insurance-type-copy small {
        color: #64748b;
        line-height: 1.6;
    }

    .bcare-statements-page .bcare-car-plate-wrapper {
        margin: 0 !important;
    }

    .bcare-statements-page .plate-section {
        display: flex;
        flex: 1;
        flex-direction: column;
        gap: 0.5rem;
        min-width: 0;
        max-width: 180px;
    }

    .bcare-statements-page .plate-label {
        color: #64748b;
        font-size: 0.75rem;
        font-weight: 600;
        text-align: center;
    }

    .bcare-statements-page .bcare-car-plate-container {
        display: flex;
        gap: 12px;
        align-items: stretch;
        width: min(100%, 520px);
        max-width: none;
        justify-content: flex-start;
        margin: 0;
        padding: 1rem;
        border: 1px solid #d7e0e8;
        border-radius: 14px;
        background: #fff;
        box-shadow: none;
    }

    .bcare-statements-page .plate-input {
        display: block;
        width: 100%;
        padding: 14px 10px;
        border: 1px solid #d7e0e8;
        border-radius: 10px;
        background: #fff;
        font-size: 1.4rem;
        font-weight: 700;
        text-align: center;
        box-shadow: none;
        font-family: 'Cairo', sans-serif;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .bcare-statements-page .plate-input:focus {
        border-color: #146394;
        box-shadow: 0 0 0 3px rgba(20, 99, 148, 0.16);
        transform: none;
    }

    .bcare-statements-page .additional-driver-section {
        padding: 1.25rem;
        border: 1px solid #dce7ef;
        border-inline-start: 4px solid #faa62e;
        border-radius: 14px;
        background: #f8fbfd;
    }

    @media (max-width: 640px) {
        .bcare-statements-page .insurance-type-options {
            grid-template-columns: 1fr;
        }

        .bcare-statements-page .bcare-car-plate-container {
            gap: 0.5rem;
            padding: 0.75rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .bcare-statements-page .insurance-type-card,
        .bcare-statements-page .plate-input {
            transition: none;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    function checkLength( input ) {
        var maxLength = 4;
        if ( input.value.length > maxLength ) {
            input.value = input.value.slice( 0, maxLength );
        }
    }

    // Additional Driver Toggle
    document.addEventListener('DOMContentLoaded', function() {
        const additionalDriverYes = document.getElementById('additional_driver_yes');
        const additionalDriverNo = document.getElementById('additional_driver_no');
        const additionalDriverDetails = document.getElementById('additionalDriverDetails');

        function toggleDriverDetails() {
            if (additionalDriverYes && additionalDriverYes.checked) {
                additionalDriverDetails.style.display = 'block';
                // Make fields required when visible
                const driverInputs = additionalDriverDetails.querySelectorAll('input');
                driverInputs.forEach(input => {
                    if (input.type !== 'radio' && input.type !== 'checkbox') {
                        input.setAttribute('required', 'required');
                    }
                });
            } else {
                additionalDriverDetails.style.display = 'none';
                // Remove required when hidden
                const driverInputs = additionalDriverDetails.querySelectorAll('input');
                driverInputs.forEach(input => {
                    input.removeAttribute('required');
                    input.value = ''; // Clear values
                });
            }
        }

        if (additionalDriverYes && additionalDriverNo) {
            additionalDriverYes.addEventListener('change', toggleDriverDetails);
            additionalDriverNo.addEventListener('change', toggleDriverDetails);

            // Check on page load (for old values)
            toggleDriverDetails();
        }

        const plateNumberInput = document.getElementById('car_plate_number_ar');
        const plateTextInput = document.getElementById('car_plate_text_ar');

        if (plateNumberInput) {
            plateNumberInput.addEventListener('input', function() {
                this.value = this.value
                    .replace(/[0-9]/g, digit => String.fromCharCode(digit.charCodeAt(0) + 1584))
                    .replace(/[^٠-٩]/g, '')
                    .slice(0, 4);

                if (this.value.length === 4 && plateTextInput) {
                    plateTextInput.focus();
                }
            });
        }

        if (plateTextInput) {
            plateTextInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^أ-ي\s]/g, '').slice(0, 5);
            });
        }

        // Date Input - Prevent Past Dates
        const documentStartDate = document.getElementById('document_start_date');
        const driverBirthDate = document.getElementById('driver_birth_date');

        if (documentStartDate) {
            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            documentStartDate.setAttribute('min', today);

            // Prevent manual entry of past dates
            documentStartDate.addEventListener('change', function() {
                const selectedDate = new Date(this.value);
                const todayDate = new Date(today);

                if (selectedDate < todayDate) {
                    this.value = today;
                    // Show warning message
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'تنبيه',
                            text: 'لا يمكن اختيار تاريخ في الماضي. تم تعيين التاريخ إلى اليوم.',
                            confirmButtonText: 'حسناً',
                            confirmButtonColor: '#146394'
                        });
                    } else {
                        alert('لا يمكن اختيار تاريخ في الماضي');
                    }
                }
            });

            // Add visual feedback on focus
            documentStartDate.addEventListener('focus', function() {
                this.style.borderColor = '#146394';
                this.style.boxShadow = '0 0 0 3px rgba(20, 99, 148, 0.1)';
            });

            documentStartDate.addEventListener('blur', function() {
                this.style.borderColor = '#e2e8f0';
                this.style.boxShadow = 'none';
            });
        }

        // Set maximum date for driver birth date (18 years ago minimum)
        if (driverBirthDate) {
            const maxDate = new Date();
            maxDate.setFullYear(maxDate.getFullYear() - 18);
            driverBirthDate.setAttribute('max', maxDate.toISOString().split('T')[0]);

            const minDate = new Date();
            minDate.setFullYear(minDate.getFullYear() - 70);
            driverBirthDate.setAttribute('min', minDate.toISOString().split('T')[0]);
        }
    });
</script>
@endpush