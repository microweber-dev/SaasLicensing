<?php

namespace Modules\SaasLicensing\Filament\Resources\LicenseResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use MicroweberPackages\Notification\Models\NotificationMailLog;
use Modules\SaasLicensing\Filament\Resources\LicenseResource;
use Modules\SaasLicensing\Models\ExtendedSubscriptionPlan;
use Modules\SaasLicensing\Notifications\UserLicenseActivatedNotification;
use Modules\SaasLicensing\Services\LicenseService;
use Modules\SaasLicensing\Models\License;
use App\Models\User;
use Illuminate\Support\Facades\Notification;

class CreateLicense extends CreateRecord
{
    protected static string $resource = LicenseResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $licensableModel = null;
        $expirationDays = null;
        $isLifetime = false;

        if ($data['licensable_type'] === 'subscription_plans') {
            $licensableModel = ExtendedSubscriptionPlan::find($data['licensable_id']);

            if ($licensableModel) {
                $isLifetime = $licensableModel->billing_interval === 'lifetime';

                if (!$isLifetime) {
                    switch ($licensableModel->billing_interval) {
                        case 'annually':
                            $expirationDays = 365;
                            break;
                        case 'monthly':
                            $expirationDays = 30;
                            break;
                        case 'weekly':
                            $expirationDays = 7;
                            break;
                    }
                }
            }
        }

        if (!$licensableModel) {
            throw new \Exception('Licensable model not found');
        }

        $license = LicenseService::addLicense(
            licensableModel: $licensableModel,
            domain: $data['domain'],
            userId: $data['user_id'],
            expirationDays: $expirationDays,
            isLifetime: $isLifetime,
            isTrial: $data['is_trial'],
            licenseKey: $data['license_key']
        );

        if (!$license) {
            throw new \Exception('Failed to create license');
        }

        // Send notification
        $user = User::find($data['user_id']);
        if ($user) {
            $notification = new UserLicenseActivatedNotification([
                'licenseKey' => $data['license_key'],
                'isLifetime' => $isLifetime,
                'expirationDays' => $expirationDays,
            ]);

            Notification::sendNow($user, $notification);

            // Log the email
            $mailLog = new NotificationMailLog();
            $mailLog->type = 'UserLicenseActivatedNotification';
            $mailLog->notifiable_type = 'user';
            $mailLog->notifiable_id = $data['user_id'];
            $mailLog->html = $notification->toMail($user)->render();
            $mailLog->save();
        }

        return $license->toArray();
    }
}
