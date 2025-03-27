<?php

namespace Modules\SaasLicensing\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Product\Models\Product;
use Modules\SaasBilling\Models\SubscriptionPlan;

class LicensedProduct extends Model
{
    protected $table = 'ls_licensed_products';

    protected $fillable = [
        'license_id',
        'licensable_id',
        'licensable_type',
        'licensable_prefix',
    ];

    public function licensableTypeName()
    {
        $licensableType = $this->licensable_type;
        if ($licensableType == 'products') {
            return $this->hasOneThrough(Product::class, 'licensable_id');
        }
        if ($licensableType == 'subscription_plans') {
            return $this->hasOneThrough(SubscriptionPlan::class, 'licensable_id');
        }
    }

    public function title() {

        $licensableType = $this->licensable_type;
        $licensableId = $this->licensable_id;

        if ($licensableType == 'product') {
            $product = Product::find($licensableId);
            if ($product) {
                return $product->title;
            }
        }

        if ($licensableType == 'subscription_plans') {
            $subscriptionPlan = SubscriptionPlan::find($licensableId);
            if ($subscriptionPlan) {
                return $subscriptionPlan->name;
            }
        }

        return 'Unknown';

    }

}
