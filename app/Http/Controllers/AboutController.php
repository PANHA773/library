<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stat;
use App\Models\TeamMember;

class AboutController extends Controller
{
    public function index()
    {
        $stats = Stat::take(3)->get();
        $members = TeamMember::all();
        return view('about', compact('stats', 'members'));
    }
}
