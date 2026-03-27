<?php

namespace App\Http\Controllers;

class AdminPetController extends Controller
{
    public function index()
    {
        return view('admin.adminpet');
    }
}
