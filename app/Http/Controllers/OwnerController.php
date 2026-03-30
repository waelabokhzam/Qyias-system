<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Indicator;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OwnerController extends Controller
{
    public function dashboard(){
      $id = auth()->user()->id;
      $now = Carbon::now();
      $limit = $now->copy()->addHours(36);
  
      $owner = User::withCount([
        // كل المؤشرات
        'indicators as total_indicators',

        // In Progress
        'indicators as in_progress_count' => function ($q) {
            $q->where('status', 1);
        },

        // Under Review
        'indicators as under_review_count' => function ($q) {
            $q->where('status', 2);
        },

        // Completed
        'indicators as completed_count' => function ($q) {
            $q->where('status', 3);
        },

        'indicators as expired_count' => function ($q) use ($now) {
        $q->where('deadline', '<=', $now);
        },
        'indicators as due_soon_count' => function ($q) use ($now, $limit) {
            $q->whereBetween('deadline', [$now, $limit]);
        },
    ])->findOrFail($id);

        return view('owner.dashboard',compact('owner'));
    }

    public function all_indicator(){
      $id = auth()->user()->id;
      $indicator = Indicator::with(['owner','reviewers'])->where('owner_id',$id)->get();

      return view('owner.all_indicator',compact('indicator'));
    }

    public function edit_indicator($id){
      $indicator = Indicator::find($id);
      if($indicator){
        return view('owner.edit_indicator',compact('indicator'));
      }
    }

    public function uploadDocuments(Request $request, $indicatorId)
{
    $indicator = Indicator::findOrFail($indicatorId);

    // فقط Owner أو Admin يمكنه رفع الملفات
    if(auth()->user()->role != 'admin' && auth()->id() != $indicator->owner_id) {
        abort(403, 'Unauthorized action.');
    }

    $request->validate([
        'documents.*' => 'required|file|max:10240'
    ]);

    foreach ($request->file('documents') as $file) {
        $path = Storage::disk('public')->put('documents', $file);

        Document::create([
            'indicator_id' => $indicatorId,
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'file_type' => $file->getClientOriginalExtension(),
        ]);
    }

    return redirect()->back()->with('session_success', 'Documents uploaded successfully');
  }
  public function downloadDocument($documentId)
  {
      $document = Document::findOrFail($documentId);
      $indicator = $document->indicator;
      $user = auth()->user();

      // فقط Admin، Owner، أو Reviewer المخصص يمكنه تنزيل
      if($user->role == 'admin'
          || $user->id == $indicator->owner_id
          || ($user->role == 'reviewer' && $indicator->reviewers->contains($user->id))) {
          return response()->download(storage_path('app/public/'.$document->file_path), $document->file_name);
      }

      abort(403, 'Unauthorized access.');
  }

    public function deleteDocument($id)
  {
      $document = Document::findOrFail($id);
      $indicator = $document->indicator;
      $user = auth()->user();

      // فقط Admin أو Owner
      if ($user->role !== 'admin' && $user->id !== $indicator->owner_id) {
          abort(403, 'Unauthorized action.');
      }

      // حذف الملف من التخزين
      if (Storage::disk('public')->exists($document->file_path)) {
          Storage::disk('public')->delete($document->file_path);
      }

      // حذف السجل من قاعدة البيانات
      $document->delete();

      $redirects = [
            'admin'    => 'admin/indicator_is_progress/list',
            'owner' => 'reviewer/indicator/list',
        ];
    //   return redirect('owner/indicator/list')->with('session_success', 'Document deleted successfully');
    return redirect()->back();
  }

  public function select_indicator(){
    $indicator = Indicator::with(['reviewers'])->where('status',0)->get();
    return view('owner.assign_indicator',compact('indicator'));
  }

  public function assign_indicator($id){
    $indicator = Indicator::find($id);
    if($indicator){
      $user_id = auth()->user()->id;
      $indicator->owner_id = $user_id;
      $indicator->status = 1;
      $indicator->save();
      session()->flash('session_success', 'Assign Done !');
      return redirect('owner/indicator/list');
    }
  }

  public function progress_indicator(){
    $user_id = auth()->user()->id;
    $indicator = Indicator::with(['owner','reviewers','documents'])->where('status',1)->where('owner_id',$user_id)->get();
    return view('owner.progress_indicator',compact('indicator'));
  }

  public function markCompleted(Request $request, $id)
    {
        $indicator = Indicator::findOrFail($id);

        // // أمان: فقط المالك
        // if (auth()->id() !== $indicator->owner_id) {
        //     abort(403);
        // }

        $indicator->is_completed = $request->has('is_completed') ? 1 : 0;
        $indicator->status = $indicator->is_completed ? 2 : $indicator->status;
        $indicator->save();
         session()->flash('session_success', 'Indicator status updated successfully');
        return redirect('owner/indicator/list');
        
    }


  public function under_review_indicator(){
    $userId = auth()->user()->id;
    $indicator = Indicator::with(['owner','reviewers','documents'])->where('owner_id',$userId)->where('status',2)->get();
    return view('owner.under_review',compact('indicator'));
  }

  public function completed_indicator_indicator(){
    $userId = auth()->user()->id;
      $indicator = Indicator::with(['owner','reviewers','documents'])->where('owner_id',$userId)->where('status',3)->get();
      return view('owner.completed',compact('indicator'));
    }

     public function expired_indicator(){
    $now = Carbon::now();

        $indicator = Indicator::with(['documents', 'owner', 'reviewers'])
            ->where('deadline', '<=', $now)
            ->where('status', '!=', 3)
            ->orderBy('deadline', 'desc')
            ->get();
      return view('owner.indicator_expired',compact('indicator'));
    }

      public function deadline()
    {
        $now = Carbon::now();
        $limit = $now->copy()->addHours(36);
        $userId = auth()->id();

        $indicator = Indicator::with(['documents', 'owner', 'reviewers'])
          ->where('deadline', '>', $now)
          ->where('deadline', '<=', $limit)
          ->where('status', '!=', 3)
          ->where('owner_id',$userId)
          ->orderBy('deadline', 'asc')
          ->get();
        return view('owner.indicator_deadline', compact('indicator'));
    }
}
