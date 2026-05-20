<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AuditTrailResource;
use App\Models\AuditTrail;
use Illuminate\Http\Request;

class AuditTrailController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['mesaj' => 'İcazə yoxdur. Admin səlahiyyəti tələb olunur.'], 403);
        }

        $trails = AuditTrail::with('user')
            ->when($request->filled('action'), fn($q) => $q->where('action', $request->action))
            ->when($request->filled('model_type'), fn($q) => $q->where('model_type', $request->model_type))
            ->when($request->filled('user_id'), fn($q) => $q->where('user_id', $request->user_id))
            ->latest()
            ->paginate(20);

        return AuditTrailResource::collection($trails);
    }
}