<?php


namespace App\Services;

use App\Enums\NotificationType;
use App\Models\FieldTeam;
use App\Models\FieldTeamMember;
use App\Models\User;

class FieldTeamService
{


    public function addMemberToFieldTeam(FieldTeam $fieldTeam, $data)
    {
        FieldTeamMember::create([
            'field_team_id' => $fieldTeam->id,
            'user_id' => $data['user_id'],
            'role' => $data['role'],
        ]);


        $user = User::find($data['user_id']);

        sendDatabaseNotification(
            $user,
            __('app.database_notifications.team_member_added_title', [], 'ar'),
            __('app.database_notifications.team_member_added_body', ['team' => $fieldTeam->name], 'ar'),
            'heroicon-o-user-group',
            NotificationType::Success
        );
    }


    public function removeMemberFromFieldTeam(FieldTeam $fieldTeam, $data)
    {
        \App\Models\FieldTeamMember::where('field_team_id', $fieldTeam->id)
            ->where('user_id', $data['user_id'])
            ->delete();
    }
}
