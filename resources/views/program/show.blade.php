@extends('program.layout')
@section('content')<h1>{{ $program->nama }}</h1><p>{{ $program->deskripsi }}</p><p>ID: {{ $program->id }}</p><a href="{{ route('program.index') }}">Kembali</a>@endsection
