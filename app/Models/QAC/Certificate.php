<?php

namespace App\Models\QAC;

use App\Models\MAR\SalesPlan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Certificate extends Model
{
    use HasFactory;
    protected $table = 'certificates';
    protected $fillable = [
        'date_coa',
        'SOPID',
        'coa_number',
        'coa_lot',
        'coa_tank',
        'result_FFA',
        'result_moisture',
        'result_IV',
        'result_dobi',
        'spec_FFA',
        'spec_moisture',
        'spec_IV',
        'spec_dobi',
        'coa_user',
        'coa_mgr',
        'status',
        'status_approve',
        'status_reject',
        'coa_remark',
        'result_shell',
        'result_kn_moisture',
        'spec_shell',
        'spec_kn_moisture',
    ];

    public function soPlan()
    {
        return $this->belongsTo(SalesPlan::class, 'SOPID', 'SOPID');
    }
}
