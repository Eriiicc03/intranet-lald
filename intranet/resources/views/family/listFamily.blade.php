@extends('layouts.app')
@section('titulo', 'LALD - Llista de Families')



@section('content')
<a href="{{route('families.create')}}"> Nueva familia</a>
<table>
    @foreach ($families as $family)
    <tr>
        <td>{{$family->user}}</td>
        <td>{{$family->password}}</td>
        <td><a href="{{ route('families.show', $family) }}">Info</a></td>
    </tr>
    @endforeach
    @stop