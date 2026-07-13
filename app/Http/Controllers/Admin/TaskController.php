<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Task;
use App\Models\TaskView;
use App\Models\Plan;
use App\Models\ReffEarning;
use Validator;
use Illuminate\Support\Facades\Auth;
class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:admin_browse_task']);
       

    }
    public function index(){
        $tasks = Task::where('status','active')->get();
        return view('admin.tasks.index',get_defined_vars());
    }


    public function tasksAjax(){
        ini_set('memory_limit', '256M'); 
        $tasks = Task::where('status','active')->orderBy('id','DESC');
        return datatables()->of($tasks)
        ->addIndexColumn()
        ->addColumn('views', function($row) {
            $views = '';
            $views ='<span class="badge bg-primary">'.$row->views->count().'</span>';
            return $views ;
        })
        ->addColumn('viewby', function($row) {
            $viewsBy = '';
            $viewsBy = '<button class="btn btn-sm btn-warning dropdown-toggle" id="activeLinkExample" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Show</button>';
            $viewsBy .= '<div class="dropdown-menu" aria-labelledby="activeLinkExample">';
        
            // Only load the first 5 views, or paginate views if necessary
            $views = $row->views()->take(5)->get(); // Limit to 5 views
        
            foreach ($views as $view) {
                $viewsBy .= '<a class="dropdown-item" href="#">' . ($view->user ? $view->user->username : 'Unknown') . '</a>';
            }
        
            $viewsBy .= '</div>';
            return $viewsBy;
        })
        ->addColumn('action', function($row) {
            $btn = '';
            $btn = '<div class="btn-group me-1">
                    <button class="btn dropdown-toggle mb-1 btn-primary" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="'.route('admin.task.edit',$row->id).'">Edit</a>
                        <a class="dropdown-item" onclick="confirmation(event)" href="'. route('admin.task.activate',$row->id).'">Activate</a>
                        <a class="dropdown-item" onclick="confirmation(event)" href="'. route('admin.task.disable',$row->id).'">Disable</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" onclick="confirmation(event)" href="'.route('admin.task.delete',$row->id).'">Delete</a>
                       </div>
                    </div>';
            return $btn;
        })
       
        ->rawColumns(['views','viewby','action'])
        ->toArray();
    }

    public function disableTasks(){
        
        return view('admin.tasks.disable',get_defined_vars());
    }

    public function tasksDisableAjax(){
        ini_set('memory_limit', '256M'); 
        $tasks = Task::where('status','disable')->orderBy('id','DESC');
        return datatables()->of($tasks)
        ->addIndexColumn()
        ->addColumn('views', function($row) {
            $views = '';
            $views ='<span class="badge bg-primary">'.$row->views->count().'</span>';
            return $views ;
        })
        ->addColumn('viewby', function($row) {
            $viewsBy = '';
            $viewsBy = '<button class="btn btn-sm btn-warning dropdown-toggle" id="activeLinkExample" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Show</button>';
            $viewsBy .= '<div class="dropdown-menu" aria-labelledby="activeLinkExample">';
        
            // Only load the first 5 views, or paginate views if necessary
            $views = $row->views()->take(5)->get(); // Limit to 5 views
        
            foreach ($views as $view) {
                $viewsBy .= '<a class="dropdown-item" href="#">' . ($view->user ? $view->user->username : 'Unknown') . '</a>';
            }
        
            $viewsBy .= '</div>';
            return $viewsBy;
        })
        ->addColumn('action', function($row) {
            $btn = '';
            $btn = '<div class="btn-group me-1">
                    <button class="btn dropdown-toggle mb-1 btn-primary" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="'.route('admin.task.edit',$row->id).'">Edit</a>
                        <a class="dropdown-item" onclick="confirmation(event)" href="'. route('admin.task.activate',$row->id).'">Activate</a>
                        <a class="dropdown-item" onclick="confirmation(event)" href="'. route('admin.task.disable',$row->id).'">Disable</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" onclick="confirmation(event)" href="'.route('admin.task.delete',$row->id).'">Delete</a>
                       </div>
                    </div>';
            return $btn;
        })
       
        ->rawColumns(['views','viewby','action'])
        ->toArray();
    }

    public function create(){
        return view('admin.tasks.create',get_defined_vars());
    }

    public function store(Request $request){
        $request->validate([
            'title' => ['required', 'string', 'max:555'],
            'social_media' => ['required', 'string', 'max:255'],
            'task_type' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'string', 'max:255'],
            'amount' => ['required'],
            'link' => ['required', 'string', 'max:555'],
        ]);

        $task = Task::create([
        'title' => $request->title,
        'social_media' => $request->social_media,
        'task_type' => $request->task_type,
        'code' => $request->code,
        'code_number' => $request->code_number,
        'amount' => $request->amount,
        'duration' => $request->duration,
        'link' => $request->link,
        'status' => 'active',
        ]);
        return redirect()->route("admin.tasks")->with('message','This Task Created Successfully!');;
    }

    public function edit($id){
        $task = Task::find($id);
        return view('admin.tasks.edit',get_defined_vars());
    }

    public function update(Request $request ,$id){   
        
    $request->validate([
        'title' => ['required', 'string', 'max:555'],
        'social_media' => ['required', 'string', 'max:255'],
        'task_type' => ['required', 'string', 'max:255'],
        'code' => ['required', 'string', 'max:255'],
        'duration' => ['required', 'string', 'max:255'],
        'amount' => ['required'],
        'link' => ['required', 'string', 'max:555'],
    ]);
    $task = Task::find($id);
    $task->update([
        'title' => $request->title,
        'social_media' => $request->social_media,
        'task_type' => $request->task_type,
        'code' => $request->code,
        'code_number' => $request->code_number,
        'amount' => $request->amount,
        'duration' => $request->duration,
        'link' => $request->link,
        'status' => 'active',
    ]);

    return redirect()->route("admin.tasks")->with('message','This Task Updated Successfully!');
    }

    public function delete($id){
        $task = Task::find($id);
        $task->delete();
        return redirect()->route("admin.tasks")->with('message','This Task Deleted Successfully!');
    }

    public function activate($id){
        $task = Task::find($id);
        $task->status = 'active';
        $task->update();
        return redirect()->route("admin.tasks")->with('message','This Task Activate Successfully!');
    }

    
    public function disable($id){
        $task = Task::find($id);
        $task->status = 'disable';
        $task->update();
        return redirect()->route("admin.tasks")->with('message','This Task Disable Successfully!');
    }

    public function taskVerfication(){
        $tasks = TaskView::whereIn('status',['pending','proccess'])->get();
        return view('admin.task-verify',get_defined_vars());
    }

    public function taskVerficationReject($id){
        $task = TaskView::find($id);
        $task->status = 'cancel';
        $task->update();
        return redirect()->route('admin.task.verification')->with('message','This Task Rejected Successfully');

    }

    public function taskVerficationApprove($id){
        $task = TaskView::find($id);
        $task->status = 'approved';
        $task->update();
        $ptc = Task::where('id',$task->task_id)->first();
        $ptc->increment('showed');
        $ptc->decrement('remain');
        $ptc->update();
       
        $user = User::find($task->user_id);
        $user->balance += $ptc->amount;
        $user->total_earning += $ptc->amount;
        $user->update();

        if(isset($user->referral_id)){
            $lvl1 = User::find($user->referral_id);
            if(isset($lvl1)){
               $plan = Plan::find($lvl1->plan);
               if(isset($plan) && $plan->id > 3){
               $per =  $ptc->amount * ($plan->lvl1/100);
               $addEarning = new ReffEarning();
               $addEarning->user_id = $lvl1->id;
               $addEarning->from = $user->id;
               $addEarning->level = 1;
               $addEarning->task_id = $ptc->id;
               $addEarning->percentage = 10;
               $addEarning->amount = $per;
               $addEarning->save();
               $lvl1->total_earning += $per;
               $lvl1->balance += $per;
               $lvl1->referral_income += $per;
               $lvl1->update();
               }
               if(isset($lvl1->referral_id)){
                $lvl2 = User::find($lvl1->referral_id);
                if(isset($lvl2)){
                    $plan2 = Plan::find($lvl2->plan);
                    if(isset($plan2) && $plan2->id > 3){
                    $per =  $ptc->amount * ($plan2->lvl2/100);
                    $addEarning = new ReffEarning();
                    $addEarning->user_id = $lvl2->id;
                    $addEarning->from = $user->id;
                    $addEarning->level = 2;
                    $addEarning->task_id = $ptc->id;
                    $addEarning->percentage = 3;
                    $addEarning->amount = $per;
                    $addEarning->save();
                    $lvl2->total_earning += $per;
                    $lvl2->balance += $per;
                    $lvl2->referral_income += $per;
                    $lvl2->update();
                    }
                    if(isset($lvl2->referral_id)){
                        $lvl3 = User::find($lvl2->referral_id);
                        if(isset($lvl3)){
                            $plan3 = Plan::find($lvl3->plan);
                            if(isset($plan3) && $plan3->id > 3){
                            $per =  $ptc->amount * ($plan3->lvl3/100);
                            $addEarning = new ReffEarning();
                            $addEarning->user_id = $lvl3->id;
                            $addEarning->from = $user->id;
                            $addEarning->level = 3;
                            $addEarning->task_id = $ptc->id;
                            $addEarning->percentage = 2;
                            $addEarning->amount = $per;
                            $addEarning->save();
                            $lvl3->total_earning += $per;
                            $lvl3->balance += $per;
                            $lvl3->referral_income += $per;
                            $lvl3->update();
                            }
                        }
                    }
                }
            }
        }
    }
    return redirect()->route('admin.task.verification')->with('message','This Task Verified Successfully');
    }


    public function addTaskEarning(Request $request){
        $user = User::where('username',$request->username)->first();
        if(!isset($user)){
            return redirect()->back()->with('message','This Username Not Found!');

        }
        $userId = 1; // Set the specific user ID
        $dailyLimit = 10;
        
        $startDate = Carbon::create(2024, 4, 1);
        $endDate = Carbon::create(2024, 5, 5);
        
        $tasks = Task::where('social_media', 'youtube')
                     ->where('task_type', 'video')
                     ->get();
        
        $currentDate = $startDate->copy();
        $taskIndex = 0;
        
        while ($currentDate->lte($endDate) && $taskIndex < $tasks->count()) {
            for ($i = 0; $i < $dailyLimit && $taskIndex < $tasks->count(); $i++) {
                $task = $tasks[$taskIndex];
        
                TaskView::create([
                    'user_id'    => $userId,
                    'task_id'    => $task->id,
                    'earning'    => $task->earning, // <-- Pull earning from task
                    'created_at' => $currentDate->copy()->addSeconds(rand(0, 86400)),
                    'updated_at' => $currentDate->copy()->addSeconds(rand(0, 86400)),
                ]);
        
                $taskIndex++;
            }
        
            $currentDate->addDay();
        }
    }
}
