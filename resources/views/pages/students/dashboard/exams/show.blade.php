@extends('layouts.master')
@section('css')
    @livewireStyles
@endsection
    @section('title')
        إجراء اختبار
    @stop
@section('page-header')
    <!-- breadcrumb -->
@endsection
    @section('PageTitle')
        إجراء اختبار
    @stop
    <!-- breadcrumb -->
@section('content')

    @livewire('show-question', ['quizze_id' => $quizze_id, 'student_id' => $student_id])

@endsection
@section('js')
    @toastr_js
    @toastr_render
    @livewireScripts
@endsection
