<?php

namespace App\Services;
use Illuminate\Support\Facades\DB;

class CommonService
{
    public function activityLog($action, $model, $message, $data = null)
    {
        $yard_role_id = $this->GetYardId();
        $role_id = $yard_role_id[0];
        
        DB::table('activity_logs')->insert([
            'action' => $action,
            'model'  => $model,
            'message' => $message,
            'data' => json_encode($data),
            'created_by' => auth()->id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
