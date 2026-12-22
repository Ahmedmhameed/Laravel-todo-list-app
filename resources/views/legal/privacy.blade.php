@extends('legal.layout')

@section('title', 'Privacy | Apex Task')
@section('heading', 'Privacy')

@section('text')
    <p>This page says what Apex Task, a project that is still being built, keeps about you and what it does with it.</p>

    <h2>What is kept</h2>
    <ul>
        <li>Your account: name, email address, a hash of your password (not the password itself), your two-factor secret and recovery codes (encrypted) and passkeys if you set them up, and your settings (timezone, theme and notification choices).</li>
        <li>What you create or are part of: teams and memberships, projects, tasks, subtasks, checklists, comments, events, labels, invitations you send, and which tasks you are assigned to or watch.</li>
        <li>A history of changes (the activity log) and your notifications.</li>
        <li>Sign-in data: a session record with your IP address and browser, and a cookie that keeps you signed in if you ask to be remembered.</li>
    </ul>

    <h2>Who sees it</h2>
    <p>Members of your teams see your name and the team content their role allows, and your email address where you are invited or listed as a member. Whoever runs the server this app is on can read the database.</p>

    <h2>Email</h2>
    <p>Your email address is used to confirm your account, to reset your password, to send team invitations, and to tell you about tasks: being assigned, new comments and status changes. You can turn task notification email off in Settings. Account and invitation email is still sent.</p>

    <h2>Other services your browser contacts</h2>
    <p>Pages load fonts and icons from Google Fonts, and the sign-in pages load images from Google. Google therefore receives your IP address and browser details when those files are fetched.</p>

    <h2>When an account is deleted</h2>
    <p>You can delete your account in Settings, on the Account tab. When an account is deleted:</p>
    <ul>
        <li>It is refused while you are the only owner of a team that has other members. Ownership has to be transferred first.</li>
        <li>Your tasks that belong to no project are deleted with their subtasks, as are your personal events.</li>
        <li>Teams in which you are the only member are deleted with their content.</li>
        <li>Tasks, projects, events and invitations you created in other people's teams are handed to the team's owner, who starts watching the tasks.</li>
        <li>Your comments and activity log entries stay, shown as "deleted user".</li>
        <li>You are removed from every team and from task assignments and watcher lists.</li>
    </ul>
    <p>Copies in server logs or backups, if the server has them, are not covered by these rules.</p>
@endsection
