<?php

namespace App\Http\Controllers;

use App\Models\Withdraw;
use App\Models\Deposit;
use App\Models\Investment;
use App\Models\PurchaseCard;
use App\Models\Merchant;

class AttachmentController extends Controller
{
    public function withdraw($id)
    {
        $model = Withdraw::findOrFail($id);
        return $this->streamAttachment($model);
    }

    public function deposit($id)
    {
        $model = Deposit::findOrFail($id);
        return $this->streamAttachment($model);
    }

    public function investment($id)
    {
        $model = Investment::findOrFail($id);
        return $this->streamAttachment($model);
    }

    public function purchaseCard($id)
    {
        $model = PurchaseCard::findOrFail($id);
        return $this->streamAttachment($model);
    }

    public function merchant($id)
    {
        $model = Merchant::findOrFail($id);
        return $this->streamAttachment($model);
    }

    /**
     * Stream base64-encoded attachment data stored on the given model.
     *
     * @param  mixed  $model
     * @return \Symfony\Component\HttpFoundation\Response
     */
    protected function streamAttachment($model)
    {
        if (empty($model->attachment_data)) {
            abort(404);
        }

        $mime = $model->attachment_mime ?: 'image/jpeg';
        $data = base64_decode($model->attachment_data);

        return response($data)->header('Content-Type', $mime);
    }
}

