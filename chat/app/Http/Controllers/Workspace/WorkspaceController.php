<?php

namespace App\Http\Controllers\Workspace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Workspace\StoreWorkspaceRequest;
use App\Http\Requests\Workspace\UpdateWorkspaceRequest;
use App\Http\Responses\Workspace\WorkspaceSuccessResponse;
use App\Http\Responses\Workspace\WorkspaceErrorResponse;
use App\Models\Workspace;
use Illuminate\Http\Request;

class WorkspaceController extends Controller
{
    public function index(Request $request)
    {
        $workspaces = Workspace::where('owner_id', $request->user()->_id)->get();

        return WorkspaceSuccessResponse::send(['workspaces' => $workspaces], 'Workspaces retrieved successfully');
    }

    public function store(StoreWorkspaceRequest $request)
    {
        $workspace = Workspace::create([
            'name' => $request->name,
            'description' => $request->description,
            'owner_id' => $request->user()->_id,
        ]);

        return WorkspaceSuccessResponse::send(['workspace' => $workspace], 'Workspace created successfully', 201);
    }

    public function update(UpdateWorkspaceRequest $request, $id)
    {
        $workspace = Workspace::where('_id', $id)
            ->where('owner_id', $request->user()->_id)
            ->first();

        if (!$workspace) {
            return WorkspaceErrorResponse::send('Workspace not found or unauthorized', null, 404);
        }

        $workspace->update($request->only(['name', 'description']));

        return WorkspaceSuccessResponse::send(['workspace' => $workspace], 'Workspace updated successfully');
    }

    public function destroy(Request $request, $id)
    {
        $workspace = Workspace::where('_id', $id)
            ->where('owner_id', $request->user()->_id)
            ->first();

        if (!$workspace) {
            return WorkspaceErrorResponse::send('Workspace not found or unauthorized', null, 404);
        }

        $workspace->delete();

        return WorkspaceSuccessResponse::send([], 'Workspace deleted successfully');
    }
}
