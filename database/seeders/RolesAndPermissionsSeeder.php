<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // // 1. Manually generate Resource-Based Permissions (12 Resources * 11 Actions)
        // $resources = [
        //     'User',
        //     'Citizen',
        //     'Neighborhood',
        //     'FieldTeam',
        //     'FieldTask',
        //     'FieldTaskReport',
        //     'DamageReport',
        //     'Role',


        //     'Recommendation',
        //     'GisFlag',
        //     'SpatialCorrectionRequest',
        //     'GisReview'
        // ];

        // $actions = [
        //     'ViewAny',
        //     'View',
        //     'Create',
        //     'Update',
        //     'Delete',
        //     'Restore',
        //     'ForceDelete',
        //     'ForceDeleteAny',
        //     'RestoreAny',
        //     'Replicate',
        //     'Reorder',
        // ];

        // foreach ($resources as $resource) {
        //     foreach ($actions as $action) {
        //         Permission::firstOrCreate(['name' => "{$action}:{$resource}", 'guard_name' => 'web']);
        //     }
        // }

        // // 2. Custom Permissions (23 Actions)
        // $customPermissions = [
        //     // Damage Report Workflow
        //     'Approve:DamageReport',
        //     'Reject:DamageReport',
        //     'Escalate:DamageReport',
        //     'AddRejection:Recommendation',
        //     'AddPreapproval:Recommendation',
        //     'AddFieldTaskActivation:Recommendation',
        //     'ChangeStatus:DamageReport',
        //     // 'Transition:DamageReport' ,
        //     'Request:GISReview',
        //     'Export:DamageReport',
        //     'Reroute:DamageReport',
        //     // Recommendations
        //     'Approve:Recommendation',

        //     // Field Tasks
        //     'Activate:FieldTask',
        //     'Approve:FieldTask',
        //     'Complete:FieldTask',
        //     'Submit:FieldTaskReport',

        //     // Field Teams
        //     'AddMember:FieldTeam',
        //     'RemoveMember:FieldTeam',

        //     // GIS
        //     'Propose:SpatialCorrection',
        //     'Approve:SpatialCorrection',
        //     'Reject:SpatialCorrection',

        //     // Governance
        //     'View:GovernanceDashboard',
        //     'Download:FieldTaskPdf',
        //     'Finalize:EscalatedReport',
        //     'Resolve:Dispute',
        // ];

        // foreach ($customPermissions as $permission) {
        //     Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        // }

        // 3. Create Roles and Assign Permissions

        // ── Complaint Permissions ──
        $complaintPermissions = [
            'ViewAny:Complaint',
            'View:Complaint',
            'Respond:Complaint',
            'Reject:Complaint',
            'Escalate:Complaint',
            'Reopen:Complaint',
            'ViewInternalNotes:Complaint',
            'Delete:Complaint',
        ];

        foreach ($complaintPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // super_admin
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        // district_supervisor
        $districtSupervisor = Role::firstOrCreate(['name' => 'district_supervisor', 'guard_name' => 'web']);
        $districtSupervisor->syncPermissions(Permission::whereIn('name', [
            'ViewAny:DamageReport',
            'View:DamageReport',
            'AddRejection:Recommendation',
            'AddPreapproval:Recommendation',
            'AddFieldTaskActivation:Recommendation',
            'ChangeStatus:DamageReport',
            'ViewAny:Citizen',
            'ViewAny:Neighborhood',
            // Complaint permissions
            'ViewAny:Complaint',
            'View:Complaint',
            'Respond:Complaint',
            'Reject:Complaint',
            'Escalate:Complaint',
            'ViewInternalNotes:Complaint',
        ])->get());

        // general_supervisor
        $generalSupervisor = Role::firstOrCreate(['name' => 'general_supervisor', 'guard_name' => 'web']);
        $generalSupervisor->syncPermissions(Permission::whereIn('name', array_unique(array_merge(
            $districtSupervisor->permissions->pluck('name')->toArray(),
            [
                'Transition:DamageReport',
                'Escalate:DamageReport',
                'Reroute:DamageReport',
                'Approve:Recommendation',
                'Activate:FieldTask',
                'Approve:FieldTask',
                'Download:FieldTaskPdf',
                'Approve:SpatialCorrection',
                'Create:FieldTask',
                'Update:FieldTask',
                'Create:FieldTeam',
                'AddMember:FieldTeam',
                'RemoveMember:FieldTeam',

                'Update:FieldTeam',
                'ViewAny:User',
                'View:User',
                // Extra complaint permissions for general supervisor
                'Reopen:Complaint',
                'Delete:Complaint',
            ]
        )))->get());

        // field_team_member
        $fieldTeamMember = Role::firstOrCreate(['name' => 'field_team_member', 'guard_name' => 'web']);
        $fieldTeamMember->syncPermissions(Permission::whereIn('name', [
            'ViewAny:DamageReport',
            'View:DamageReport',
            'ViewAny:FieldTask',
            'View:FieldTask',
            'ViewAny:FieldTeam',
            'View:FieldTeam',
            'ViewAny:FieldTaskReport',
            'View:FieldTaskReport',
            'Create:FieldTaskReport',
            'Submit:FieldTaskReport',

        ])->get());

        // gis_reviewer
        $gisReviewer = Role::firstOrCreate(['name' => 'gis_reviewer', 'guard_name' => 'web']);
        $gisReviewer->syncPermissions(Permission::whereIn('name', [
            'ViewAny:DamageReport',
            'View:DamageReport',
            'Create:GisFlag',
            'Create:SpatialCorrectionRequest',
            'ViewAny:FieldTask',
            'View:FieldTask',
            'Propose:SpatialCorrection',
        ])->get());

        // Arabic Aliases
        // $this->aliasRole('district_supervisor', 'مشرف حي');
        // $this->aliasRole('general_supervisor', 'مشرف الأحياء');
        // $this->aliasRole('super_admin', 'مشرف النظام');
        // $this->aliasRole('gis_reviewer', 'مراجع نظم المعلومات الجغرافية');
        // $this->aliasRole('field_team_member', 'عضو فريق ميداني');
    }

    protected function aliasRole(string $original, string $alias): void
    {
        $role = Role::firstOrCreate(['name' => $alias, 'guard_name' => 'web']);
        $originalRole = Role::findByName($original, 'web');
        $role->syncPermissions($originalRole->permissions);
    }
}
