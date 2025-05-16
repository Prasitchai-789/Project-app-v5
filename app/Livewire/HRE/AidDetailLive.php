<?php

namespace App\Livewire\HRE;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\HRE\DocumentAid;

class AidDetailLive extends Component
{
    use WithPagination;

    public $code_aid;
    public $date_in;
    public $date_doc;
    public $title_aid;
    public $list_aid;
    public $agency_aid;
    public $group_aid;
    public $amount_aid;
    public $date_out;
    public $file_aid;
    public $image_aid;
    public $user_receive;
    public $type_aid;
    public $status_aid;
    public $user_dept;
    public $dept_aid;
    public $remark;
    public $detailID;

    public function mount()
    {
        $this->detailID = (int) session('detailId');
    }
    public function render()
    {
        $detailId = DocumentAid::find($this->detailID);
        $this->code_aid = $detailId->code_aid;
        $this->date_in = $detailId->date_in;
        $this->date_doc = $detailId->date_doc;
        $this->title_aid = $detailId->title_aid;
        $this->list_aid = $detailId->list_aid;
        $this->agency_aid = $detailId->agency_aid;
        $this->group_aid = $detailId->group_aid;
        $this->amount_aid = $detailId->amount_aid;
        $this->date_out = $detailId->date_out;
        $this->file_aid = $detailId->file_aid;
        $this->image_aid = $detailId->image_aid;
        $this->user_receive = $detailId->user_receive;
        $this->type_aid = $detailId->type_aid;
        $this->status_aid = $detailId->status_aid;
        $this->user_dept = $detailId->user_dept;
        $this->dept_aid = $detailId->dept_aid;
        $this->remark = $detailId->remark;
        $cards = DocumentAid::orderBy('created_at', 'desc')->get();
        return view('livewire.hre.aid-detail-live', [
            'cards' => $cards,
            'detailId' => $detailId
        ]);

    }

}
