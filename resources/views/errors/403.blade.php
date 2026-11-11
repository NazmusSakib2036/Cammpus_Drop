@extends('errors.layout')

@section('code', '403')
@section('badge', 'Access Restricted')
@section('title', 'Access Denied')
@section('heading', 'You do not have permission to view this portal')
@section('message', 'This workspace belongs to a different account role (Admin, Verified Supplier, or Club Organizer). Please sign in with an authorized account.')

@section('extra')
<div class="pt-1">
    <a href="{{ url('/login') }}" class="inline-block text-xs font-bold text-violet-600 dark:text-violet-400 hover:underline">
        Switch Account / Sign In &rarr;
    </a>
</div>
@endsection
