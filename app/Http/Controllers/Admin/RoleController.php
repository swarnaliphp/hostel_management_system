<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
    public function index(){
        $roles=Role::latest()->get();
        return view('admin.roles.list',compact('roles'));
    }

     public function create(){
        $roles=Role::latest()->get();
        return view('admin.roles.create');
    }

    public function store(Request $request){
        $validate=$request->validate([
            'name'=> 'required|unique:roles,name'
        ]);
        Role::create($validate);
        return redirect('admin.role.list')->with('success', 'Role created Successfully');
    }
}
