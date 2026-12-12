<?php

namespace App\Observers;

use App\Events\DashboardUpdated;
use App\Events\NewInsuranceRequestCreated;
use App\Models\InsuranceRequest;
use App\Models\InsuranceRequestCard;
use App\Models\Payment;
use App\Support\LiveBroadcast;
use Illuminate\Database\Eloquent\Model;

/**
 * Live-monitoring events for everything the operations room shows besides the
 * client row: insurance requests, their cards and their payment.
 *
 * Registered for InsuranceRequest, InsuranceRequestCard and Payment. Every change
 * reaches the private `dashboard` channel once, after commit, so the operations room
 * and the Filament pages refresh from the server instead of polling.
 */
class InsuranceRequestObserver
{
    public function created(Model $model): void
    {
        if ($model instanceof InsuranceRequest) {
            LiveBroadcast::send(new NewInsuranceRequestCreated($model));

            return;
        }

        $this->changed($model, 'created');
    }

    public function updated(Model $model): void
    {
        $this->changed($model, 'updated');
    }

    public function deleted(Model $model): void
    {
        $this->changed($model, 'deleted');
    }

    private function changed(Model $model, string $action): void
    {
        $requestId = $model instanceof InsuranceRequest
            ? (int) $model->getKey()
            : (int) $model->getAttribute('insurance_request_id');

        $data = ['insurance_request_id' => $requestId, 'status' => $action];

        if ($model instanceof Payment) {
            $data['form_type'] = 'payment';
            $data['payment_id'] = (int) $model->getKey();
        } elseif ($model instanceof InsuranceRequestCard) {
            $data['form_type'] = 'card';
        }

        LiveBroadcast::send(new DashboardUpdated('insurance_request_' . $action, $data));
    }
}
