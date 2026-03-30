<?php

namespace App\Http\Controllers;

use App\Models\Indicator;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReviewerController extends Controller
{
    public function dashboard(){

      $now = Carbon::now();
      $limit = $now->copy()->addHours(36);
      $id = auth()->user()->id;

      $reviewer = User::withCount([
        // كل المؤشرات
        'reviewingIndicators as total_indicators',

        // Approve count
        'reviewingIndicators as approve_count' => function ($q) {
            $q->where('ap_rej', 1);
        },

        // Reject count
        'reviewingIndicators as reject_count' => function ($q) {
            $q->where('ap_rej', 2);
        },

        // Under Review
        'reviewingIndicators as under_review_count' => function ($q) {
            $q->where('ap_rej',0)->where('status', 2);
        },

        // not strated
        'reviewingIndicators as not_started' => function ($q) {
            $q->where('owner_id', null);
        },
        'reviewingIndicators as expired_count' => function ($q) use ($now) {
        $q->where('deadline', '<=', $now)->where('status','!=',3);
        },
        'reviewingIndicators as due_soon_count' => function ($q) use ($now, $limit) {
            $q->whereBetween('deadline', [$now, $limit]);
        },

    ])->findOrFail($id);

        return view('reviewer.dashboard',compact('reviewer'));
    }

    public function all_indicator(){
      $reviewer = auth()->user();

      $indicator = $reviewer->reviewingIndicators()
        ->with(['owner', 'reviewers'])
        ->orderBy('created_at', 'desc')
        ->get();
        
      return view('reviewer.all_indicator',compact('indicator'));
    }

    public function approved_indicator(){
        $reviewer = auth()->user();

      $indicator = $reviewer->reviewingIndicators()
        ->with(['owner', 'reviewers'])
        ->where('ap_rej', 1)
        ->orderBy('created_at', 'desc')
        ->get();
        
      return view('reviewer.appoved_indicator',compact('indicator'));
    }

    public function rejected_indicator(){
        $reviewer = auth()->user();

      $indicator = $reviewer->reviewingIndicators()
        ->with(['owner', 'reviewers'])
        ->where('ap_rej', 2)
        ->orderBy('created_at', 'desc')
        ->get();
        
      return view('reviewer.rejected_indicator',compact('indicator'));
    }

      public function under_review(){
        $reviewer = auth()->user();

      $indicator = $reviewer->reviewingIndicators()
        ->with(['owner', 'reviewers'])
        ->where('ap_rej', 0)->where('status',2)
        ->orderBy('created_at', 'desc')
        ->get();
        
      return view('reviewer.indicator_underreview',compact('indicator'));
    }

      public function is_started(){
        $reviewer = auth()->user();

      $indicator = $reviewer->reviewingIndicators()
        ->with(['owner', 'reviewers'])
        ->where('owner_id',null)
        ->orderBy('created_at', 'desc')
        ->get();
        
      return view('reviewer.is_started',compact('indicator'));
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
        ->whereHas('reviewers', function($query) use ($userId) {
            $query->where('users.id', $userId); // فقط المؤشرات الخاصة بالمستخدم الحالي
        })
        ->orderBy('deadline', 'asc')
        ->get();
        return view('reviewer.indicator_deadline', compact('indicator'));
    }

    public function expired()
    {
       $now = Carbon::now();
    $limit = $now->copy()->addHours(36);
    $userId = auth()->id();

    $indicator = Indicator::with(['documents', 'owner', 'reviewers'])
        ->where('deadline', '<=', $now)
            ->where('status', '!=', 3)
        ->whereHas('reviewers', function($query) use ($userId) {
            $query->where('users.id', $userId); // فقط المؤشرات الخاصة بالمستخدم الحالي
        })
        ->orderBy('deadline', 'asc')
        ->get();
        return view('reviewer.indicator_expired', compact('indicator'));
    }
}
