<?php

namespace App\Http\Controllers\Team;

use App\Http\Controllers\Controller;
use App\Http\Requests\Team\StoreTeamRequest;
use App\Http\Requests\Team\UpdateTeamRequest;
use App\Http\Responses\Team\TeamSuccessResponse;
use App\Http\Responses\Team\TeamErrorResponse;
use App\Models\Team;
use App\Models\Workspace;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $workspaceId = $request->query('workspace_id');

        if (!$workspaceId) {
            return TeamErrorResponse::send('workspace_id is required', null, 400);
        }

        $workspace = Workspace::where('_id', $workspaceId)
            ->where('owner_id', $request->user()->_id)
            ->first();

        if (!$workspace) {
            return TeamErrorResponse::send('Workspace not found or unauthorized', null, 404);
        }

        $teams = Team::where('workspace_id', $workspaceId)->get();

        return TeamSuccessResponse::send(['teams' => $teams], 'Teams retrieved successfully');
    }

    public function store(StoreTeamRequest $request)
    {
        $workspace = Workspace::where('_id', $request->workspace_id)
            ->where('owner_id', $request->user()->_id)
            ->first();

        if (!$workspace) {
            return TeamErrorResponse::send('Workspace not found or unauthorized', null, 404);
        }

        $team = Team::create([
            'name' => $request->name,
            'workspace_id' => $request->workspace_id,
        ]);

        return TeamSuccessResponse::send(['team' => $team], 'Team created successfully', 201);
    }

    public function update(UpdateTeamRequest $request, $id)
    {
        $team = Team::find($id);

        if (!$team) {
            return TeamErrorResponse::send('Team not found', null, 404);
        }

        $workspace = Workspace::where('_id', $team->workspace_id)
            ->where('owner_id', $request->user()->_id)
            ->first();

        if (!$workspace) {
            return TeamErrorResponse::send('Unauthorized', null, 403);
        }

        $team->update(['name' => $request->name]);

        return TeamSuccessResponse::send(['team' => $team], 'Team updated successfully');
    }

    public function destroy(Request $request, $id)
    {
        $team = Team::find($id);

        if (!$team) {
            return TeamErrorResponse::send('Team not found', null, 404);
        }

        $workspace = Workspace::where('_id', $team->workspace_id)
            ->where('owner_id', $request->user()->_id)
            ->first();

        if (!$workspace) {
            return TeamErrorResponse::send('Unauthorized', null, 403);
        }

        $team->delete();

        return TeamSuccessResponse::send([], 'Team deleted successfully');
    }
}
