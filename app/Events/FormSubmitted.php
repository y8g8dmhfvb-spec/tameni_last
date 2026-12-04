<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class FormSubmitted
{
    use Dispatchable;

    public string $formId;
    public string $status;
    public string $timestamp;
    public string $message;

    /**
     * Create a new event instance.
     */
    public function __construct(
        string $formId,
        string $status = 'success',
        string $message = ''
    ) {
        $this->formId = $formId;
        $this->status = $status;
        $this->timestamp = now()->format('Y-m-d H:i:s');
        $this->message = $message ?: ($status === 'success' ? 'تم إرسال النموذج بنجاح' : 'حدث خطأ في الإرسال');
    }

}
