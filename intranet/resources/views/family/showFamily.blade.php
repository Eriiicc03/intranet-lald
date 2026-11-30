@extends('layouts.app')
@section('titulo', 'Mostra Familia')



@section('content')
<a href="{{route('families.show')}}"> Mostrar familias</a>
<table>
    <tr><th>ID</th>      <td>{{$family->id}}</td></tr>
    <tr><th>Usuario</th> <td>{{$family->user}}</td></tr>
    <tr><th>Creado</th>  <td>{{$family->created_at}}</td></tr>
</table>
@endsection