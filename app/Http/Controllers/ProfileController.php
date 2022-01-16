<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.index');
    }

    public function update(Request $request)
    {
        $this->validate($request,[
            'name'    => 'required',
            'email'   => 'required',
            'phone'   => 'nullable',
            'avatar'  => 'nullable'
        ]);

        try {
            $user_id = Auth::user()->id;
            $user = User::findOrFail($user_id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;

            if ($request->hasFile('avatar')) {
                $file = $request->file('avatar');
                @unlink(public_path('upload/user_images/'.$user->avatar));
                $filename = 'IMG_'.date('YmdHi').'.'.$file->getClientOriginalExtension();
                $file->move(public_path('upload/user_images'),$filename);
                $user->avatar = $filename;
            }

            $user->save();
            return back()->with('success','Profile update succesfully.');

        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Profile update failed!');
        }







    }
}
