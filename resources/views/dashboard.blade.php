@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@if(auth()->user()->isAdmin())
    @include('dashboards.admin')
@elseif(auth()->user()->isDoctor())
    @include('dashboards.doctor')
@elseif(auth()->user()->isNurse())
    @include('dashboards.nurse')
@endif
@endsection
