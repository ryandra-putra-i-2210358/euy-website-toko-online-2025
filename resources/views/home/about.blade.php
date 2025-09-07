@extends('layouts.app')

@section('title', 'About')

@section('navbar')
    @include('component.navbar')
@endsection

@section('content')
    
    @include('about_component.cover_about')

    @include('about_component.team_about')

    @include('about_component.testimony_about')
    
    @include('about_component.distributor_about')

    @include('about_component.partner_about')


@endsection

@section('fotter')
    @include('component.fotter')
@endsection