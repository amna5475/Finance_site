@extends('layouts.master')

@section('master_content')
    @include('layouts.header')

    @yield('content')

    @include('layouts.footer')
@endsection
