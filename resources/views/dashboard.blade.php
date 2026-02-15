@extends('layout.main') {{-- Bukan layouts.app --}}

@section('content')
  @viteReactRefresh
  @vite('resources/js/app.jsx')

  <div id="dashboard"></div> {{-- Ini akan di-render oleh React --}}
@endsection
