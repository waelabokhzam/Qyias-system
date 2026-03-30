<?php
namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Indicator;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class Admincontroller extends Controller
{
    public function dashboard()
    {
        $now           = Carbon::now();
        $limit         = $now->copy()->addHours(36);
        $all_indicator = (object) [
            'total_indicators'   => Indicator::count(),
            'not_started'        => Indicator::where('status', 0)->count(),
            'in_progress_count'  => Indicator::where('status', 1)->count(),
            'under_review_count' => Indicator::where('status', 2)->count(),
            'completed_count'    => Indicator::where('status', 3)->count(),
            'expired_count'      => Indicator::where('deadline', '<=', $now)
                ->where('status', '!=', 3)
                ->count(),
            'due_soon_count'     => Indicator::where('deadline', '>', $now)
                ->where('deadline', '<=', $limit)
                ->where('status', '!=', 3)
                ->count(),
        ];
        $users = User::all();
        return view('admin.dashboard', compact('all_indicator', 'users'));
    }

    public function view()
    {
        $indicator = Indicator::with(['owner', 'reviewers'])->get();
        return view('admin.list', compact('indicator'));
    }
    public function add()
    {
        return view('admin.create');
    }
    public function create(Request $request)
    {
        $header  = 'Create | Indicator';
        $validat = Validator::make($request->all(), [
            'name'         => 'required',
            'r_number'     => 'required|unique:indicator,reference_number',
            'description'  => 'required',
            'requirements' => 'required',
            'deadline'     => 'required',
        ]);
        if ($validat->fails()) {
            return redirect()->back()->withErrors($validat)->withInput();
        }

        $indicator = Indicator::create([
            'reference_number' => $request->r_number,
            'indicator_name'   => $request->name,
            'description'      => $request->description,
            'requirements'     => $request->requirements,
            'deadline'         => $request->deadline,
        ]);

        session()->flash('session_success', 'Create Done !');
        return redirect('admin/indicator/list');
    }
    public function edit(Request $request, $id)
    {
        $indicator = Indicator::find($id);
        if ($indicator) {
            return view('admin.edit_indicator', compact('indicator'));
        }
    }

    public function viewdetails($id)
    {
        $indicator = Indicator::find($id);
        if ($indicator) {
            $indicator->with(['documents', 'owner', 'reviewers'])->get();
            return view('admin.view_indicator', compact('indicator'));
        }
    }

    public function edit_details(Request $request, $id)
    {
        $indicator = Indicator::find($id);
                     // تحديد قيمة ap_rej
        $ap_rej = 0; // القيمة الافتراضية

        if ($request->filled('ap_rej')) {
            if ($request->ap_rej == 1) {
                $ap_rej = 1;
            } elseif ($request->ap_rej == 2) {
                $ap_rej = 2;
            }
        }
        $indicator->notes  = $request->notes;
        $indicator->ap_rej = in_array($request->ap_rej, [1, 2]) ? $request->ap_rej : 0;
        $indicator->status = in_array($request->ap_rej, [1, 2]) ? 3 : $indicator->status;
        $indicator->save();

        session()->flash('session_success', 'Update Done !');
        $redirects = [
            'admin'    => 'admin/indicator_is_progress/list',
            'reviewer' => 'reviewer/indicator/list',
        ];

        return redirect($redirects[auth()->user()->role] ?? '/');
    }

    public function update(Request $request, $id)
    {
        $indicator = Indicator::find($id);

        if ($indicator) {
            $validat = Validator::make($request->all(), [
                'indicator_name'   => 'required',
                'reference_number' => [
                    'required', Rule::unique('indicator', 'reference_number')->ignore($id)],
                'description'      => 'required',
                'requirements'     => 'required',
                'deadline'         => 'required|date|after:now',
                'status'           => 'required|in:0,1,2,3',
            ]);
            if ($validat->fails()) {
                return redirect()->back()->withErrors($validat)->withInput();
            }
            $indicator->reference_number = $request->reference_number;
            $indicator->indicator_name   = $request->indicator_name;
            $indicator->description      = $request->description;
            $indicator->requirements     = $request->requirements;
            $indicator->deadline         = $request->deadline;
            $indicator->status           = $request->status;
            if ($request->is_completed == 1) {
                $indicator->is_completed = 1;
            } else {
                $indicator->is_completed = 0;
            }
            $indicator->save();
        }
        session()->flash('session_success', 'Update Done !');
        return redirect('admin/indicator/list');
    }

    public function updatefile(Request $request, $id)
    {
        $indicator = Indicator::find($id);
        if ($indicator) {
            $validat = Validator::make($request->all(), [
                'documents.*' => 'required|file|max:10240',
            ]);
            if ($validat->fails()) {
                return redirect()->back()->withErrors($validat)->withInput();
            }
            if ($request->hasFile('documents')) {

                foreach ($request->file('documents') as $file) {

                    $originalName = $file->getClientOriginalName();
                    $extension    = $file->getClientOriginalExtension();

                    // البحث عن ملف بنفس الاسم لنفس المؤشر
                    $existingDocument = Document::where('indicator_id', $id)
                        ->where('file_name', $originalName)
                        ->first();

                    // إذا كان موجوداً، نحذف الملف القديم
                    if ($existingDocument) {
                        if (Storage::disk('public')->exists($existingDocument->file_path)) {
                            Storage::disk('public')->delete($existingDocument->file_path);
                        }
                    }

                    // تخزين الملف الجديد
                    $path = Storage::disk('public')->put('documents', $file);

                    if ($existingDocument) {
                        // تحديث السجل القديم
                        $existingDocument->update([
                            'file_path' => $path,
                            'file_type' => $extension,
                        ]);
                    } else {
                        // إنشاء سجل جديد
                        Document::create([
                            'indicator_id' => $id,
                            'file_path'    => $path,
                            'file_name'    => $originalName,
                            'file_type'    => $extension,
                        ]);
                    }
                }
                return redirect()->back();
            }
        }
    }

    public function assign_owner($id)
    {
        $indicator = Indicator::find($id);
        if ($indicator) {
            if ($indicator->status == 2 || $indicator->status == 3) {
                session()->flash('session_error', 'This Indicator is Under Review Or Closed !');
                return redirect('admin/indicator/list');
            }
        }
        $users = User::where('role', 'owner')->get();
        return view('admin.assign_owner', compact('indicator', 'users'));
    }
    public function update_owner(Request $request, $id)
    {
        $validat = Validator::make($request->all(), [
            'owner_id' => 'required|exists:users,id',
        ]);
        if ($validat->fails()) {
            return redirect()->back()->withErrors($validat)->withInput();
        }

        $indicator           = Indicator::findOrFail($id);
        $indicator->owner_id = $request->owner_id;
        $indicator->status   = 1;
        $indicator->save();
        session()->flash('session_success', 'Update Done !');
        return redirect('admin/indicator/list');
    }

    public function assign_reviewer($id)
    {
        $indicator = Indicator::find($id);
        if ($indicator) {
            if ($indicator->status == 3) {
                session()->flash('session_error', 'This Indicator is Closed !');
                return redirect('admin/indicator/list');
            }
        }
        $users = User::where('role', 'reviewer')->get();
        return view('admin.assign_reviewer', compact('indicator', 'users'));
    }

    public function update_reviewer(Request $request, $id)
    {
        $indicator = Indicator::findOrFail($id);

        $request->validate([
            'reviewers'   => 'nullable|array',
            'reviewers.*' => 'exists:users,id',
        ]);

        // 🔥 هنا يتم الحفظ في indicator_reviewer
        $indicator->reviewers()->sync($request->reviewers ?? []);
        session()->flash('session_success', 'Update Done !');
        return redirect('admin/indicator/list');
    }

    public function not_started()
    {
        $indicator = Indicator::with(['documents', 'owner', 'reviewers'])->where('status', 0)->get();
        return view('admin.indicator_not_started', compact('indicator'));
    }

    public function is_progress()
    {
        $indicator = Indicator::with(['documents', 'owner', 'reviewers'])->where('status', 1)->get();
        return view('admin.indicator_progress', compact('indicator'));
    }

    public function is_completed()
    {
        $indicator = Indicator::with(['documents', 'owner', 'reviewers'])->where('status', 3)->get();
        return view('admin.indicator_completed', compact('indicator'));
    }

    public function is_under_review()
    {
        $indicator = Indicator::with(['documents', 'owner', 'reviewers'])->where('status', 2)->get();
        return view('admin.indicator_under_review', compact('indicator'));
    }

    public function is_approved()
    {
        $indicator = Indicator::with(['documents', 'owner', 'reviewers'])->where('ap_rej', 1)->get();
        return view('admin.indicator_approved', compact('indicator'));
    }
    public function is_reject()
    {
        $indicator = Indicator::with(['documents', 'owner', 'reviewers'])->where('ap_rej', 2)->get();
        return view('admin.indicator_reject', compact('indicator'));
    }

    public function deadline()
    {
        $now   = Carbon::now();
        $limit = Carbon::now()->addHours(36);

        $indicator = Indicator::with(['documents', 'owner', 'reviewers'])
            ->where('deadline', '>', $now)
            ->where('deadline', '<=', $limit)
            ->where('status', '!=', 3)
            ->orderBy('deadline', 'asc')
            ->get();
        return view('admin.indicator_deadline', compact('indicator'));
    }
    public function expired()
    {
        $now = Carbon::now();

        $indicator = Indicator::with(['documents', 'owner', 'reviewers'])
            ->where('deadline', '<=', $now)
            ->where('status', '!=', 3)
            ->orderBy('deadline', 'desc')
            ->get();
        return view('admin.indicator_expired', compact('indicator'));
    }
}
