<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $from = $request->from ?? date('Y-m-d');
        $to = $request->to ?? date('Y-m-d');

        $filters = $request->only(['from','to']);

        $totalNoOfTaks = Task::filter($filters)->count();
        $totalPendingNoOfTaks = Task::filter($filters)->where('status',1)->count();
        $totalCompletedNoOfTaks = Task::filter($filters)->where('status',2)->count();

        $totalWorkers = User::role('worker')->get();

        $workerDetails = [];
        foreach($totalWorkers as $totalWorker)
        {
            $userTotalNoOfTaks = Task::filter($filters)->where('created_by',$totalWorker->id)->count();
            $userTotalPendingNoOfTaks = Task::filter($filters)->where('created_by',$totalWorker->id)->where('status',1)->count();
            $userTotalCompletedNoOfTaks = Task::filter($filters)->where('created_by',$totalWorker->id)->where('status',2)->count();

            $workerDetails[] = [
                'name' => $totalWorker->name,
                'email' => $totalWorker->email,
                'total_no_of_tasks' => $userTotalNoOfTaks,
                'total_pending_no_of_tasks' => $userTotalPendingNoOfTaks,
                'total_completed_no_of_tasks' => $userTotalCompletedNoOfTaks,
            ];
        }
        
        return view('home',compact('totalNoOfTaks','totalPendingNoOfTaks','totalPendingNoOfTaks','totalCompletedNoOfTaks','workerDetails','from','to'));
    }
}
