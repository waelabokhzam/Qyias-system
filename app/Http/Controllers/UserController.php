<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function view_users()
    {
        $users = User::all();
        return view('admin.users.list',compact('users'));
    }

    public function view_user($id){
        $user = User::find($id);
        return view('admin.users.view',compact('user'));
    }

    public function edit_user($id){
        $user = User::find($id);
        return view('admin.users.edit',compact('user'));
    }

    public function update_user(Request $request,$id){
        $user = User::find($id);
        if($user){
            $validat = Validator::make($request->all(), [
            'name'         => 'required',
            'email' => [
            'required',
            'email',
            Rule::unique('users')->ignore($user->id), // يسمح بنفس الإيميل إذا لم يتغير
            ],
            'password'       => 'nullable|min:8',
            'status' => 'required',
            'role'     => 'required',
              ]);
              if ($validat->fails()) {
                  return redirect()->back()->withErrors($validat)->withInput();
              }
              $user->name = $request->name;
              $user->email = $request->email;
              $user->role = $request->role;
              $user->status = $request->status;
              if (!empty($request['password'])) {
              $user->password = Hash::make($request['password']);
          }
          $user->save();
          return redirect('admin/users/view/'.$user->id);
        }
        session()->flash('session_error', 'This Indicator is Closed !');
        return redirect('admin/users/list');
    }

    public function add_user(){
        return view('admin.users.create');
    }

    public function create_user(Request $request){

        $validat = Validator::make($request->all(), [
            'name'         => 'required',
            'email' => 'required|email|unique:users,email',
            'password'       => 'required|min:8|confirmed',
            'status' => 'required',
            'role'     => 'required',
        ]);
        if ($validat->fails()) {
            return redirect()->back()->withErrors($validat)->withInput();
        }
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'    => $request->role,
            'status'    => $request->status,
            'password' => Hash::make($request->password),
        ]);
        return redirect('admin/users/view/'.$user->id);
    }
}
