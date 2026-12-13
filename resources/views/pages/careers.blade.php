@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'الوظائف - بي كير للتأمين' : 'Careers - BCare Insurance')

@section('content')
@php
    $isRtl = app()->getLocale() === 'ar';
@endphp

<div class="careers-page {{ $isRtl ? 'rtl' : 'ltr' }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    {{-- Hero Section --}}
    <section class="page-hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">{{ $isRtl ? 'انضم إلى فريق بي كير' : 'Join the BCare Team' }}</h1>
                <p class="hero-subtitle">
                    {{ $isRtl
                        ? 'نبني معاً مستقبل التأمين الرقمي. اكتشف الفرص الوظيفية وكن جزءاً من فريقنا المتميز' 
                        : 'Together we build the future of digital insurance. Explore career opportunities and become part of our exceptional team.' }}
                </p>
            </div>
        </div>
    </section>

    {{-- Why Join Us Section --}}
    <section class="benefits-section">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">{{ $isRtl ? 'لماذا تعمل معنا؟' : 'Why Work With Us?' }}</h2>
                <p class="section-subtitle text-muted">{{ $isRtl ? 'نوفر بيئة عمل ملهمة وداعمة لنموك المهني والشخصي' : 'We provide an inspiring environment that nurtures your professional and personal growth' }}</p>
            </div>

            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                    </div>
                    <h3>{{ $isRtl ? 'تطوير مستمر ومسار مهني' : 'Continuous Development' }}</h3>
                    <p>{{ $isRtl ? 'برامج تدريبية متقدمة ودعم كامل لشهاداتك المهنية وتطوير مهاراتك.' : 'Advanced training programs and full support for your professional certifications.' }}</p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </div>
                    <h3>{{ $isRtl ? 'رعاية صحية وتأمين شامل' : 'Comprehensive Healthcare' }}</h3>
                    <p>{{ $isRtl ? 'تأمين طبي متميز لك ولعائلتك بأعلى فئات التغطية الصحية في المملكة.' : 'Premium medical insurance for you and your family with top health coverage.' }}</p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <h3>{{ $isRtl ? 'مرونة وتوازن حياة العمل' : 'Flexibility & Balance' }}</h3>
                    <p>{{ $isRtl ? 'ساعات عمل مرنة وثقافة تشجع على الإبداع والإنتاجية الحقيقية.' : 'Flexible working hours and an environment encouraging genuine creativity.' }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Open Positions --}}
    <section class="jobs-section">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">{{ $isRtl ? 'الوظائف الشاغرة حالياً' : 'Current Job Openings' }}</h2>
                <p class="section-subtitle text-muted">{{ $isRtl ? 'اختر الوظيفة المناسبة وقدم طلبك مباشرة' : 'Select the matching role and submit your application directly' }}</p>
            </div>

            <div class="jobs-list">
                <div class="job-card">
                    <div class="job-info">
                        <span class="job-department">{{ $isRtl ? 'تقنية المعلومات والبرمجة' : 'Technology & IT' }}</span>
                        <h3 class="job-title">{{ $isRtl ? 'مطور واجهات خلفية (Senior Laravel / PHP)' : 'Senior Backend Developer (Laravel / PHP)' }}</h3>
                        <div class="job-meta">
                            <span>📍 {{ $isRtl ? 'الرياض - هجين' : 'Riyadh - Hybrid' }}</span>
                            <span>⏱️ {{ $isRtl ? 'دوام كامل' : 'Full Time' }}</span>
                        </div>
                    </div>
                    <a href="#applyForm" class="btn btn-primary" onclick="selectJob('Senior Laravel Developer')">{{ $isRtl ? 'قدم الآن' : 'Apply Now' }}</a>
                </div>

                <div class="job-card">
                    <div class="job-info">
                        <span class="job-department">{{ $isRtl ? 'خدمة العملاء' : 'Customer Success' }}</span>
                        <h3 class="job-title">{{ $isRtl ? 'أخصائي خدمة عملاء ومبيعات التأمين' : 'Customer Support & Insurance Specialist' }}</h3>
                        <div class="job-meta">
                            <span>📍 {{ $isRtl ? 'الرياض - المقر الرئيسي' : 'Riyadh - HQ' }}</span>
                            <span>⏱️ {{ $isRtl ? 'دوام كامل' : 'Full Time' }}</span>
                        </div>
                    </div>
                    <a href="#applyForm" class="btn btn-primary" onclick="selectJob('Customer Support Specialist')">{{ $isRtl ? 'قدم الآن' : 'Apply Now' }}</a>
                </div>

                <div class="job-card">
                    <div class="job-info">
                        <span class="job-department">{{ $isRtl ? 'إدارة العمليات والتأمين' : 'Insurance Operations' }}</span>
                        <h3 class="job-title">{{ $isRtl ? 'مسؤول تسوية مطالبات وتدقيق وثائق' : 'Insurance Claims & Policy Auditor' }}</h3>
                        <div class="job-meta">
                            <span>📍 {{ $isRtl ? 'الرياض - المقر الرئيسي' : 'Riyadh - HQ' }}</span>
                            <span>⏱️ {{ $isRtl ? 'دوام كامل' : 'Full Time' }}</span>
                        </div>
                    </div>
                    <a href="#applyForm" class="btn btn-primary" onclick="selectJob('Insurance Claims Auditor')">{{ $isRtl ? 'قدم الآن' : 'Apply Now' }}</a>
                </div>
            </div>

            {{-- Application Form --}}
            <div id="applyForm" class="application-wrapper mt-5">
                <div class="form-header text-center mb-4">
                    <h3>{{ $isRtl ? 'نموذج التقديم المباشر' : 'Direct Application Form' }}</h3>
                    <p class="text-muted">{{ $isRtl ? 'يرجى تزويدنا ببياناتك وسيقوم فريق الموارد البشرية بالتواصل معك' : 'Please provide your details and our talent team will reach out' }}</p>
                </div>

                <form class="career-apply-form" onsubmit="handleJobSubmit(event)">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">{{ $isRtl ? 'الاسم الكامل' : 'Full Name' }}</label>
                            <input type="text" class="form-control" id="applicant_name" required placeholder="{{ $isRtl ? 'الاسم الثلاثي' : 'Full Name' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">{{ $isRtl ? 'رقم الجوال' : 'Mobile Number' }}</label>
                            <input type="tel" class="form-control" id="applicant_phone" required placeholder="05xxxxxxxx">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">{{ $isRtl ? 'البريد الإلكتروني' : 'Email Address' }}</label>
                            <input type="email" class="form-control" id="applicant_email" required placeholder="user@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">{{ $isRtl ? 'الوظيفة المستهدفة' : 'Target Position' }}</label>
                            <input type="text" class="form-control" id="applicant_position" required placeholder="{{ $isRtl ? 'اسم الوظيفة' : 'Job Title' }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ $isRtl ? 'رابط ملف LinkedIn أو السيرة الذاتية' : 'LinkedIn Profile or CV Link' }}</label>
                            <input type="url" class="form-control" id="applicant_cv_link" placeholder="https://linkedin.com/in/... (Google Drive / DropBox)">
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ $isRtl ? 'نبذة مختصرة عن خبراتك' : 'Brief Summary of Experience' }}</label>
                            <textarea class="form-control" id="applicant_notes" rows="3" placeholder="{{ $isRtl ? 'اكتب نبذة عن مؤهلاتك...' : 'Tell us about your background...' }}"></textarea>
                        </div>
                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg px-5" id="btnSubmitJob">
                                {{ $isRtl ? 'إرسال طلب التوظيف' : 'Submit Application' }}
                            </button>
                        </div>
                    </div>
                </form>
                <div id="applyAlert" class="alert alert-success mt-4 d-none">
                    {{ $isRtl ? 'تم استلام طلبك بنجاح! سيتم مراجعته والتواصل معك في حال تطابق المؤهلات.' : 'Your application has been received successfully! Our team will contact you soon.' }}
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.careers-page { background: #f8f9fa; min-height: 100vh; }
.page-hero { background: linear-gradient(135deg, #146394 0%, #1e3a8a 100%); padding: 80px 0 60px; color: white; text-align: center; }
.hero-title { font-size: 40px; font-weight: 700; margin-bottom: 16px; }
.hero-subtitle { font-size: 18px; opacity: 0.9; max-width: 650px; margin: 0 auto; line-height: 1.6; }
.benefits-section { padding: 60px 0; }
.benefits-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; }
.benefit-card { background: white; border-radius: 16px; padding: 32px 24px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center; border-top: 4px solid #146394; }
.benefit-icon { width: 64px; height: 64px; margin: 0 auto 16px; border-radius: 50%; background: #e0f2fe; color: #0369a1; display: flex; align-items: center; justify-content: center; }
.benefit-card h3 { font-size: 20px; font-weight: 700; margin-bottom: 12px; color: #1e293b; }
.benefit-card p { color: #64748b; font-size: 15px; line-height: 1.6; margin: 0; }
.jobs-section { padding: 40px 0 80px; }
.jobs-list { display: flex; flex-direction: column; gap: 16px; max-width: 900px; margin: 0 auto; }
.job-card { background: white; border-radius: 14px; padding: 24px 30px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 5px rgba(0,0,0,0.04); border: 1px solid #e2e8f0; transition: transform 0.2s, box-shadow 0.2s; }
.job-card:hover { transform: translateY(-2px); box-shadow: 0 8px 16px rgba(0,0,0,0.08); }
.job-department { font-size: 13px; font-weight: 600; color: #0284c7; background: #e0f2fe; padding: 4px 12px; border-radius: 20px; display: inline-block; margin-bottom: 8px; }
.job-title { font-size: 20px; font-weight: 700; color: #0f172a; margin: 0 0 8px; }
.job-meta { display: flex; gap: 18px; font-size: 14px; color: #64748b; }
.application-wrapper { background: white; border-radius: 16px; padding: 40px; max-width: 900px; margin: 40px auto 0; box-shadow: 0 4px 12px rgba(0,0,0,0.06); border: 1px solid #e2e8f0; }
.form-label.required::after { content: ' *'; color: #ef4444; }
.form-control { border-radius: 8px; padding: 12px 14px; border: 1px solid #cbd5e1; }
.form-control:focus { border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15); }
.btn-primary { background: #146394; border: none; font-weight: 600; border-radius: 8px; padding: 10px 24px; }
.btn-primary:hover { background: #0f4d75; }
@media (max-width: 768px) {
    .job-card { flex-direction: column; align-items: flex-start; gap: 16px; }
    .job-card .btn { width: 100%; text-align: center; }
}
</style>

<script>
function selectJob(title) {
    const input = document.getElementById('applicant_position');
    if (input) {
        input.value = title;
        input.scrollIntoView({ behavior: 'smooth', block: 'center' });
        input.focus();
    }
}

function handleJobSubmit(e) {
    e.preventDefault();
    const btn = document.getElementById('btnSubmitJob');
    const alert = document.getElementById('applyAlert');
    btn.disabled = true;
    btn.innerText = '{{ $isRtl ? "جارٍ الإرسال..." : "Sending..." }}';
    
    setTimeout(() => {
        btn.innerText = '{{ $isRtl ? "تم الإرسال بنجاح" : "Submitted" }}';
        alert.classList.remove('d-none');
        e.target.reset();
    }, 900);
}
</script>
@endsection
