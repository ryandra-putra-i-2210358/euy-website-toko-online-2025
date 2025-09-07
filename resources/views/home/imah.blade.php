{{-- pangil layout app nya suapaya ke pangil ke sini --}}
@extends('layouts.app')

{{-- kan di layouts.app ada @yield('title') pangil kesini dengan @section('title', 'NAMANYA : HOME') --}}
@section('title', 'Home')

@section('navbar')
    @include('component.navbar')
@endsection

@section('content')
    
    @include('home_component.navigator')
    
    @include('home_component.fruit')
    @include('home_component.fashion')
    @include('home_component.electronic')
    @include('home_component.pets')
    @include('home_component.toy')
    @include('home_component.medicane')
    

@endsection

@section('fotter')
    @include('component.fotter')
@endsection