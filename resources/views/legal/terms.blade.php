@extends('legal.layout')

@section('title', 'Terms of use | Apex Task')
@section('heading', 'Terms of use')

@section('text')
    <p>Apex Task is a to-do and task manager for individuals and teams. It is a project that is still being built, not a commercial service. It may change, stop working or lose data, so do not rely on it as the only copy of anything important.</p>

    <h2>Your account</h2>
    <p>You register with a name, an email address and a password, and confirm the email address before using the app. You can add a passkey in Settings and use it to sign in: that does not ask for your password. If two-factor authentication is on, you are still asked for a code. Without it, anyone who can unlock your passkey can sign in as you. You can also upload an avatar. Your avatar is shown only to you and to people who currently share a team with you. Upload only a picture you are allowed to use. Keep your password and your devices to yourself. What is done while signed in as you counts as done by you.</p>

    <h2>Teams and what you share</h2>
    <p>Tasks, projects, comments and events that belong to a team can be seen by the people in that team, according to their role. Owners and admins can change and delete team content and can remove members. A task that belongs to no project is seen only by the person who created it and the people assigned to it. A personal event is seen only by you.</p>
    <p>Add only content you are allowed to share, and nothing unlawful or meant to harm others.</p>

    <h2>Deleting things</h2>
    <p>Deleted tasks go to the Trash and can be restored from there. Deleting a team or project for good is only possible after archiving it, and removes its tasks.</p>

    <h2>Closing an account</h2>
    <p>You can delete your account in Settings, on the Account tab. You are asked for your password and shown what will be deleted. It cannot be undone.</p>
    <p>Tasks you created in team projects are not deleted: they are handed to the team's owner. Your tasks that belong to no project are deleted. If you are the only owner of a team that has other members, transfer ownership first. The <a class="text-primary hover:underline" href="{{ route('privacy') }}">privacy page</a> lists what happens to the rest of your data.</p>
@endsection
