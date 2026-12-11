@extends('errors.base')
@section('codigo', 'ERROR 403')
@section('titulo', 'No tiene acceso a esta sección')
@section('mensaje')
{{ ($exception ?? null)?->getMessage() ?: 'Su cuenta no tiene permiso para ver esta página.' }}
@endsection
