@extends('errors.layout')

@section('code', '419')
@section('badge', 'Session Expired')
@section('title', 'Page Expired')
@section('heading', 'Your security token has expired')
@section('message', 'For your account protection, forms expire after inactivity. Refresh the page and submit again cleanly.')

@section('extra')
<div class="pt-1">
    <button type="button" onclick="window.location.reload()" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition cursor-pointer">
        Refresh Page Now
    </button>
</div>
@endsection
