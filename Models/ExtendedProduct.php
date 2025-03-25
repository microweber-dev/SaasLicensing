<?php

namespace Modules\SaasLicensing\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\SaasLicensing\Traits\Licensable;
use MicroweberPackages\Product\Models\Product;

class ExtendedProduct extends Product
{
    use Licensable;
    use HasFactory;
}
