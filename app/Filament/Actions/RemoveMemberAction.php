<?php

namespace App\Filament\Actions;

use Filament\Actions\Action;

class RemoveMemberAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'remove member';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('app.remove_member'))
            ->visible(fn($record): bool => auth()->user()->can('RemoveMember:FieldTeam') && $record->members()->count() > 0)
            ->icon('heroicon-o-user-minus')
            ->color('danger')
            ->requiresConfirmation()
            ->schema([
                \Filament\Forms\Components\Select::make('user_id')
                    ->label(__('app.member'))
                    ->searchable()
                    ->required()
                    ->options(function ($record) {
                        // Get users that are already members of this team
                        $existingMemberIds = $record->members()->pluck('user_id')->toArray();
                        return \App\Models\User::whereIn('id', $existingMemberIds)
                            ->where('is_active', true)
                            ->pluck('name', 'id');
                    })
                    ->getSearchResultsUsing(function (string $search, $record) {
                        // Search users by name, excluding existing members
                        $existingMemberIds = $record->members()->pluck('user_id')->toArray();
                        return \App\Models\User::where('name', 'like', "%{$search}%")
                            ->whereIn('id', $existingMemberIds)
                            ->where('is_active', true)
                            ->limit(50)
                            ->pluck('name', 'id');
                    })
                    ->getOptionLabelUsing(fn($value): ?string => \App\Models\User::find($value)?->name),
            ])
            ->action(function (array $data, $record) {
                // Remove the team member
                \App\Models\FieldTeamMember::where('field_team_id', $record->id)
                    ->where('user_id', $data['user_id'])
                    ->delete();

                // Send success notification
                \Filament\Notifications\Notification::make()
                    ->title(__('app.member_removed_successfully'))
                    ->success()
                    ->send();
            })
            ->modalHeading(__('app.remove_member_modal_heading'))
            ->modalSubmitActionLabel(__('app.remove_member_modal_submit_action_label'))
            ->modalWidth('md');
    }
}
