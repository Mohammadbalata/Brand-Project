<?php

namespace App\Filament\Actions;

use App\Enums\FieldTeamRole;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use App\Models\User;
use App\Models\FieldTeamMember;

class AddMemberAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'add member';
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->label(__('app.add_member'))
            ->visible(auth()->user()->can('AddMember:FieldTeam'))
            ->icon('heroicon-o-user-plus')
            ->schema([
                Select::make('user_id')
                    ->label(__('app.member'))
                    ->searchable()
                    ->required()
                    ->options(function ($record) {
                        // Get users that are not already members of this team
                        return User::role('field_team_member')
                            ->where('is_active', true)
                            ->where('neighborhood_id', $record->neighborhood_id)
                            ->whereDoesntHave('fieldTeam')
                            ->pluck('name', 'id');
                    })
                    ->getSearchResultsUsing(function (string $search, $record) {
                        // Search users by name, excluding existing members
                        $existingMemberIds = $record->members()->pluck('user_id')->toArray();
                        return User::where('name', 'like', "%{$search}%")
                            ->whereNotIn('id', $existingMemberIds)
                            ->where('is_active', true)
                            ->limit(50)
                            ->pluck('name', 'id');
                    })
                    ->getOptionLabelUsing(fn($value): ?string => User::find($value)?->name),
                Select::make('role')
                    ->label(__('app.role'))
                    ->required()
                    ->options(FieldTeamRole::options())
                    ->default(FieldTeamRole::MEMBER),
            ])
            ->action(function (array $data, $record) {

                FieldTeamMember::create([
                    'field_team_id' => $record->id,
                    'user_id' => $data['user_id'],
                    'role' => $data['role'],
                ]);

                // Send success notification
                Notification::make()
                    ->title(__('app.member_added_successfully'))
                    ->success()
                    ->send();

                $user = User::find($data['user_id']);

                Notification::make()
                    ->title(__('app.database_notifications.team_member_added_title', [], 'ar'))
                    ->body(__('app.database_notifications.team_member_added_body', ['team' => $record->name], 'ar'))
                    ->icon('heroicon-o-user-group')
                    ->success()
                    ->sendToDatabase($user);
            })
            ->modalHeading(__('app.add_member_modal_heading'))
            ->modalSubmitActionLabel(__('app.add_member_modal_submit_action_label'))
            ->modalWidth('md');
    }
}
