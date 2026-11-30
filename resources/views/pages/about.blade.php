
@extends('layouts.master')

@section('content')
<div class="alert alert-primary" role="alert">
    <h1>selamat datang </h1>
    <h2>halo saya {{ $nama }}, dengan , {{ $nim }}, dari, {{$kelas}}, </h2>
	
</div>

@endsection
