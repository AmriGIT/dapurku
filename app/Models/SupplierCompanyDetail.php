<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierCompanyDetail extends Model
{
    protected $table = 'supplier_company_details';
    protected $fillable = [
        'user_id',
        'company_name',
        'nib',
    ];
    
    public function companyDetail()
    {
        return $this->hasOne(SupplierCompanyDetail::class);
    }
}
