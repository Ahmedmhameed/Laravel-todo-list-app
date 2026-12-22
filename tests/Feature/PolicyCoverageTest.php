<?php

use App\Policies\EventPolicy;
use App\Policies\ProjectPolicy;
use App\Policies\TaskCommentPolicy;
use App\Policies\TaskPolicy;
use App\Policies\TeamPolicy;

/**
 * Every public ability on a policy must appear here, and therefore in a role matrix test
 * (TeamPolicyTest, ProjectPolicyTest, TaskPolicyTest, MemberManagementPolicyTest, CalendarTest, TeamReportsTest).
 * Adding an ability without listing it fails this test, which forces a matrix entry.
 */
dataset('policy abilities', [
    'team' => [TeamPolicy::class, [
        'viewAny', 'create', 'view', 'update', 'archive', 'restore', 'delete', 'invite', 'manageMembers', 'manageTags',
        'createProject', 'transferOwnership', 'leave', 'removeMember', 'changeRole', 'resendInvitation', 'revokeInvitation', 'viewReports',
    ]],
    'project' => [ProjectPolicy::class, [
        'viewAny', 'view', 'update', 'archive', 'restore', 'delete', 'manageMembers', 'createTask', 'setMemberRole', 'removeMemberOverride',
    ]],
    'event' => [EventPolicy::class, ['view', 'create', 'update', 'delete']],
    'taskComment' => [TaskCommentPolicy::class, ['update', 'delete']],
    'task' => [TaskPolicy::class, [
        'viewAny', 'create', 'view', 'update', 'updateProgress', 'addSubtask', 'assign', 'delete', 'restore', 'comment', 'watch',
    ]],
]);

it('has a tested ability for every public policy method', function (string $policy, array $tested) {
    $abilities = collect((new ReflectionClass($policy))->getMethods(ReflectionMethod::IS_PUBLIC))
        ->reject(fn (ReflectionMethod $method) => $method->isConstructor() || $method->class !== $policy)
        ->map(fn (ReflectionMethod $method) => $method->getName())
        ->sort()
        ->values()
        ->all();

    sort($tested);

    expect($abilities)->toBe($tested);
})->with('policy abilities');
