<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ApprovalController extends Controller
{
    public function index(Request $request)
    {
        // List approvals for approver
        $approverId = $request->user()->id;
        return response()->json(Approval::where('approver_id', $approverId)->orderBy('created_at', 'desc')->paginate(20));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'request_type' => 'required|string',
            'request_id' => 'required|integer',
            'role' => 'required|string',
        ]);

        $approval = Approval::create(array_merge($data, ['status' => 'pending']));
        return response()->json($approval, 201);
    }

    public function update(Request $request, $id)
    {
        // Deprecated: use action endpoint for approvals
        return response()->json(['message' => 'Use POST /approvals/{id}/action to perform approvals'], 405);
    }

    public function action(Request $request, $id)
    {
        $approval = Approval::findOrFail($id);
        $data = $request->validate(['action' => 'required|in:approved,rejected', 'comments' => 'nullable|string']);

        $user = $request->user();
        if (! $user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // ensure approver is assigned and matches current user
        if ($approval->approver_id && $approval->approver_id !== $user->id) {
            return response()->json(['error' => 'Forbidden: not assigned approver'], 403);
        }

        try {
            $approval->status = $data['action'];
            $approval->comments = $data['comments'] ?? null;
            $approval->approver_id = $user->id;
            $approval->save();

            // Audit log
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'approval_'.$data['action'],
                'auditable_type' => $approval->request_type,
                'auditable_id' => $approval->request_id,
                'new' => $approval->toArray(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Approval action error: '.$e->getMessage()."\n".$e->getTraceAsString());
            throw $e;
        }

        // After action, evaluate the parent request status
        if ($approval->request_type === \App\Models\VacationRequest::class) {
            $vac = \App\Models\VacationRequest::find($approval->request_id);
            if ($vac) {
                if ($data['action'] === 'rejected') {
                    $vac->status = 'rejected';
                    $vac->save();
                    // TODO: send notification to employee
                } else {
                    // if all approvals approved, mark request approved
                    $pending = Approval::where('request_type', $approval->request_type)->where('request_id', $approval->request_id)->where('status', 'pending')->count();
                    $rejected = Approval::where('request_type', $approval->request_type)->where('request_id', $approval->request_id)->where('status', 'rejected')->count();
                    if ($rejected > 0) {
                        $vac->status = 'rejected';
                        $vac->save();
                        // notify employee
                        if ($vac->employee && $vac->employee->email) {
                            $vac->employee->notify(new \App\Notifications\ApprovalStatusChanged($vac));
                        }
                    } elseif ($pending === 0) {
                        $vac->status = 'approved';
                        $vac->save();
                        if ($vac->employee && $vac->employee->email) {
                            $vac->employee->notify(new \App\Notifications\ApprovalStatusChanged($vac));
                        }
                    }
                }
            }
        }

        return response()->json($approval);
    }
}
