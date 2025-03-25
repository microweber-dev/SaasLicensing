<?php

namespace Modules\SaasLicensing\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MicroweberPackages\Billing\Models\SubscriptionPlan;
use Modules\SaasLicensing\Traits\Licensable;

class ExtendedSubscriptionPlan extends SubscriptionPlan
{
    use Licensable;
    use HasFactory;
}
