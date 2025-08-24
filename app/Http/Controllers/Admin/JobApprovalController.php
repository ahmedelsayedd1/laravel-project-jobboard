<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class JobApprovalController extends Controller
{
    public function approve(Job $job) {
        $job->update(['status' => 'approved']);
        return redirect()->route('jobs.index');
    }
    public function reject(Job $job){
        $job->update(['status' => 'rejected']);
        return redirect()->route('jobs.index');
    }
}
