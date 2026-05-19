@extends('layouts.master')
@section('css')

@endsection

@section('title')
    {{trans('main_trans.Grads')}}
@stop

@section('page-header')
    <!-- breadcrumb -->
    <div class="page-title">
        <div class="row">
            <div class="col-sm-6">
                <h4 class="mb-0"> {{trans('main_trans.Grads')}}</h4>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb pt-0 pr-0 float-left float-sm-right ">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="default-color"> {{trans('main_trans.Home')}} </a></li>
                    <li class="breadcrumb-item active">{{trans('main_trans.Grads')}}</li>
                </ol>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    <!-- row -->
    <button type="button" class="button x-small" data-toggle="modal" data-target="#exampleModal">
        {{ trans('Grades_trans.add_Grade') }}
    </button>
    <br><br>

    <div class="row">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <table class="table">
            <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">{{trans('grades_trans.Name_Grade')}}</th>
                <th scope="col">{{trans('grades_trans.notes')}}</th>
                <th scope="col">{{trans('grades_trans.process')}}</th>
            </tr>
            </thead>
            <tbody>
            <?php $i=0; ?>
            @foreach($grades as $grade)
            <?php $i++; ?>
            <tr>
                <th scope="row">{{$i}}</th>
                <td>{{$grade->name}}</td>
                <td>{{$grade->notes}}</td>
                <td>
                    <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#edit{{ $grade->id }}" title="{{ trans('grades_trans.Edit') }}"><i class="fa fa-edit"></i></button>
                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#delete{{ $grade->id }}" title="{{ trans('Grades_trans.Delete') }}"><i class="fa fa-trash"></i></button>
                </td>
            </tr>

            <!-- edit_modal_Grade -->
            <div class="modal fade" id="edit{{ $grade->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title" id="exampleModalLabel">{{ trans('grades_trans.edit_Grade') }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        </div>

                        <div class="modal-body">
                            <!-- add_form -->
                            <form action="{{ route('grades.update', 'test') }}" method="post">
                                @method('patch')
                                @csrf
                                <div class="row">
                                    <div class="col">
                                        <label for="name" class="mr-sm-2">{{ trans('Grades_trans.stage_name_ar') }}:</label>
                                        <input id="name" type="text" name="name" class="form-control" value="{{ $grade->getTranslation('name', 'ar') }}" required>
                                        <input id="id" type="hidden" name="id" class="form-control" value="{{ $grade->id }}">
                                    </div>
                                    <div class="col">
                                        <label for="name_en" class="mr-sm-2">{{ trans('Grades_trans.stage_name_en') }}:</label>
                                        <input type="text" class="form-control" value="{{ $grade->getTranslation('name', 'en') }}" name="name_en" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1">{{ trans('Grades_trans.notes') }}:</label>
                                    <textarea class="form-control" name="Notes" id="exampleFormControlTextarea1" rows="3">{{ $grade->notes }}</textarea>
                                </div>
                                <br><br>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('Grades_trans.Close') }}</button>
                                    <button type="submit" class="btn btn-success">{{ trans('Grades_trans.submit') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- delete_modal_Grade -->
            <div class="modal fade" id="delete{{ $grade->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title" id="exampleModalLabel">{{ trans('Grades_trans.delete_Grade') }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('grades.destroy', 'test') }}" method="post">
                                @method('DELETE')
                                @csrf
                                {{ trans('Grades_trans.Warning_Grade') }}
                                <input id="id" type="hidden" name="id" class="form-control" value="{{ $grade->id }}">
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('Grades_trans.Close') }}</button>
                                    <button type="submit" class="btn btn-danger">{{ trans('Grades_trans.Delete') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            @endforeach
            </tbody>
        </table>

    </div>
    </div>
    </div>
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title" id="exampleModalLabel">
                        {{ trans('Grades_trans.add_Grade') }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <!-- add_form -->
                    <form action="{{ route('grades.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col">
                                <label for="name" class="mr-sm-2">{{ trans('grades_trans.stage_name_ar') }} :</label>
                                <input id="name" type="text" name="name" class="form-control">
                            </div>
                            <div class="col">
                                <label for="name_en" class="mr-sm-2">{{ trans('grades_trans.stage_name_en') }} :</label>
                                <input type="text" class="form-control" name="name_en">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="exampleFormControlTextarea1">{{ trans('grades_trans.notes') }} :</label>
                            <textarea class="form-control" name="Notes" id="exampleFormControlTextarea1" rows="3"></textarea>
                        </div>
                        <br><br>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('grades_trans.Close') }}</button>
                    <button type="submit" class="btn btn-success">{{ trans('grades_trans.submit') }}</button>

    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
    <!-- row closed -->

@endsection
@section('js')

@endsection
