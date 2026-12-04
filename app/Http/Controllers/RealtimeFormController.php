<?php

namespace App\Http\Controllers;

use App\Events\FormSubmitted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RealtimeFormController extends Controller
{
    /**
     * Display the realtime form page.
     */
    public function index()
    {
        return view('realtime-forms');
    }

    /**
     * Handle contact form submission.
     */
    public function submitContactForm(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:3|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|min:10|max:20',
            'subject' => 'required|string|min:5|max:200',
            'message' => 'required|string|min:10|max:1000',
        ], [
            'name.required' => 'الاسم مطلوب',
            'name.min' => 'الاسم يجب أن يكون 3 أحرف على الأقل',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'البريد الإلكتروني غير صحيح',
            'phone.required' => 'رقم الهاتف مطلوب',
            'subject.required' => 'الموضوع مطلوب',
            'message.required' => 'الرسالة مطلوبة',
            'message.min' => 'الرسالة يجب أن تكون 10 أحرف على الأقل',
        ]);

        if ($validator->fails()) {
            event(new FormSubmitted(
                formId: 'contact-form',
                status: 'validation_error',
                message: 'يرجى تصحيح الأخطاء التالية'
            ));

            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
                'message' => 'يرجى تصحيح الأخطاء التالية'
            ], 422);
        }

        // Simulate processing
        sleep(1);

        event(new FormSubmitted(
            formId: 'contact-form',
            status: 'success',
            message: '✅ تم إرسال رسالتك بنجاح! سنتواصل معك قريباً'
        ));

        return response()->json([
            'success' => true,
            'message' => 'تم إرسال رسالتك بنجاح!',
            'data' => $validator->validated()
        ]);
    }

    /**
     * Handle insurance quote form submission.
     */
    public function submitQuoteForm(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|min:3|max:100',
            'national_id' => 'required|string|size:14',
            'vehicle_type' => 'required|string|in:car,motorcycle,truck',
            'vehicle_year' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'insurance_type' => 'required|string|in:comprehensive,third_party',
        ], [
            'full_name.required' => 'الاسم الكامل مطلوب',
            'national_id.required' => 'الرقم القومي مطلوب',
            'national_id.size' => 'الرقم القومي يجب أن يكون 14 رقم',
            'vehicle_type.required' => 'نوع المركبة مطلوب',
            'vehicle_year.required' => 'سنة الصنع مطلوبة',
            'insurance_type.required' => 'نوع التأمين مطلوب',
        ]);

        if ($validator->fails()) {
            event(new FormSubmitted(
                formId: 'quote-form',
                status: 'validation_error',
                message: 'يرجى تصحيح البيانات المدخلة'
            ));

            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // Simulate quote calculation
        sleep(2);

        $quoteAmount = rand(2000, 8000);

        event(new FormSubmitted(
            formId: 'quote-form',
            status: 'success',
            message: "🎉 تم حساب عرض السعر بنجاح! المبلغ المقدر: {$quoteAmount} جنيه مصري"
        ));

        return response()->json([
            'success' => true,
            'quote_amount' => $quoteAmount,
            'message' => 'تم حساب عرض السعر بنجاح!'
        ]);
    }

    /** Public broadcast notifications are disabled until an authorized channel is available. */
    public function broadcastNotification()
    {
        return response()->json([
            'success' => false,
            'message' => 'تم تعطيل الإشعارات العامة لحماية بيانات المستخدمين.',
        ], 410);
    }
}
