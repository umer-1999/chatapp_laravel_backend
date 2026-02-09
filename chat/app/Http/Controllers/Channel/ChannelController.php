<?php

namespace App\Http\Controllers\Channel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Channel\StoreChannelRequest;
use App\Http\Requests\Channel\UpdateChannelRequest;
use App\Http\Responses\Channel\ChannelSuccessResponse;
use App\Http\Responses\Channel\ChannelErrorResponse;
use App\Models\Channel;
use App\Models\Team;
use App\Models\Workspace;
use Illuminate\Http\Request;

class ChannelController extends Controller
{
    public function index(Request $request)
    {
        $teamId = $request->query('team_id');

        if (!$teamId) {
            return ChannelErrorResponse::send('team_id is required', null, 400);
        }

        $team = Team::find($teamId);

        if (!$team) {
            return ChannelErrorResponse::send('Team not found', null, 404);
        }

        $workspace = Workspace::where('_id', $team->workspace_id)
            ->where('owner_id', $request->user()->_id)
            ->first();

        if (!$workspace) {
            return ChannelErrorResponse::send('Unauthorized', null, 403);
        }

        $channels = Channel::where('team_id', $teamId)->get();

        return ChannelSuccessResponse::send(['channels' => $channels], 'Channels retrieved successfully');
    }

    public function store(StoreChannelRequest $request)
    {
        $team = Team::find($request->team_id);

        if (!$team) {
            return ChannelErrorResponse::send('Team not found', null, 404);
        }

        $workspace = Workspace::where('_id', $team->workspace_id)
            ->where('owner_id', $request->user()->_id)
            ->first();

        if (!$workspace) {
            return ChannelErrorResponse::send('Unauthorized', null, 403);
        }

        $channel = Channel::create([
            'name' => $request->name,
            'team_id' => $request->team_id,
        ]);

        return ChannelSuccessResponse::send(['channel' => $channel], 'Channel created successfully', 201);
    }

    public function update(UpdateChannelRequest $request, $id)
    {
        $channel = Channel::find($id);

        if (!$channel) {
            return ChannelErrorResponse::send('Channel not found', null, 404);
        }

        $team = Team::find($channel->team_id);
        $workspace = Workspace::where('_id', $team->workspace_id)
            ->where('owner_id', $request->user()->_id)
            ->first();

        if (!$workspace) {
            return ChannelErrorResponse::send('Unauthorized', null, 403);
        }

        $channel->update(['name' => $request->name]);

        return ChannelSuccessResponse::send(['channel' => $channel], 'Channel updated successfully');
    }

    public function destroy(Request $request, $id)
    {
        $channel = Channel::find($id);

        if (!$channel) {
            return ChannelErrorResponse::send('Channel not found', null, 404);
        }

        $team = Team::find($channel->team_id);
        $workspace = Workspace::where('_id', $team->workspace_id)
            ->where('owner_id', $request->user()->_id)
            ->first();

        if (!$workspace) {
            return ChannelErrorResponse::send('Unauthorized', null, 403);
        }

        $channel->delete();

        return ChannelSuccessResponse::send([], 'Channel deleted successfully');
    }
}
