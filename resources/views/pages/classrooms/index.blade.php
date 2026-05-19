@extends('layouts.master')
@section('css')


@endsection

@section('title')
    {{ trans('classrooms_trans.classrooms') }}
@stop

@section('page-header')
    <div class="page-title">
        <div class="row">
            <div class="col-sm-6">
                <h4 class="mb-0">{{ trans('classrooms_trans.classrooms') }}</h4>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb pt-0 pr-0 float-left float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}" class="default-color">
                            {{ trans('main_trans.Home') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active">{{ trans('classrooms_trans.classrooms') }}</li>
                </ol>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <button type="button" class="button x-small" data-toggle="modal" data-target="#exampleModal">
        {{ trans('classrooms_trans.add_classroom') }}
    </button>

    <button type="button" class="button x-small" id="btn_delete_all">
        {{ trans('classrooms_trans.delete_checkbox') }}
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

        <form action="{{ route('filter_classes') }}" method="POST">
            @csrf
            <select class="selectpicker" data-style="btn-info" name="grade_id" required onchange="this.form.submit()">
                <option value="" selected disabled>{{ trans('classrooms_trans.Search_By_Grade') }}</option>
                @foreach ($grades as $grade)
                    <option value="{{ $grade->id }}">{{ $grade->name }}</option>
                @endforeach
            </select>
        </form>

        
        <table class="table" id="datatable">
            <thead>
            <tr>
                <th>
                    <input name="select_all" id="example-select-all" type="checkbox" onclick="CheckAll('box1', this)" />
                </th>
                <th scope="col">#</th>
                <th scope="col">{{ trans('classrooms_trans.name_classroom') }}</th>
                <th scope="col">{{ trans('classrooms_trans.Name_Grade') }}</th>
                <th scope="col">{{ trans('classrooms_trans.process') }}</th>
            </tr>
            </thead>
            <tbody>

            @if (isset($details))
                    <?php $List_Classes = $details; ?>
            @else
                    <?php $List_Classes = $classrooms; ?>
            @endif

            <?php $i = 0; ?>
            @foreach ($List_Classes as $classroom)
                <tr>
                        <?php $i++; ?>
                    <td><input type="checkbox" value="{{ $classroom->id }}" class="box1"></td>
                    <th scope="row">{{ $i }}</th>
                    <td>{{ $classroom->name_classroom }}</td>
                    <td>{{ $classroom->grade->name }}</td>
                    <td>
                        <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#edit{{ $classroom->id }}" title="{{ trans('classrooms_trans.Edit') }}">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#delete{{ $classroom->id }}" title="{{ trans('classrooms_trans.Delete') }}">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>

                <div class="modal fade" id="edit{{ $classroom->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title" id="exampleModalLabel">
                                    {{ trans('classrooms_trans.edit_classroom') }}
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            <div class="modal-body">
                                <form action="{{ route('classrooms.update', 'test') }}" method="post">
                                    @method('patch')
                                    @csrf
                                    <div class="row">
                                        <div class="col">
                                            <label for="name_classroom" class="mr-sm-2">
                                                {{ trans('classrooms_trans.classroom_name_ar') }}:
                                            </label>
                                            <input id="name_classroom" type="text" name="name_classroom" class="form-control" value="{{ $classroom->getTranslation('name_classroom', 'ar') }}" required>
                                            <input id="id" type="hidden" name="id" class="form-control" value="{{ $classroom->id }}">
                                        </div>
                                        <div class="col">
                                            <label for="name_classroom_en" class="mr-sm-2">
                                                {{ trans('classrooms_trans.classroom_name_en') }}:
                                            </label>
                                            <input type="text" class="form-control" value="{{ $classroom->getTranslation('name_classroom', 'en') }}" name="name_classroom_en" required>
                                        </div>
                                    </div>

                                    <div class="col">
                                        <label for="name_classroom_en" class="mr-sm-2">
                                            {{ trans('classrooms_trans.Name_Grade') }}:
                                        </label>

                                        <div class="box">
                                            <select class="fancyselect" name="grade_id">
                                                <option value="{{ $classroom->grade->id }}">
                                                    {{ $classroom->grade->name }}
                                                </option>
                                                @foreach ($grades as $grade)
                                                    <option value="{{ $grade->id }}">{{ $grade->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <br><br>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                            {{ trans('classrooms_trans.Close') }}
                                        </button>
                                        <button type="submit" class="btn btn-success">
                                            {{ trans('classrooms_trans.submit') }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="delete{{ $classroom->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title" id="exampleModalLabel">
                                    {{ trans('classrooms_trans.delete_classroom') }}
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('classrooms.destroy', 'test') }}" method="post">
                                    @method('DELETE')
                                    @csrf
                                    {{ trans('classrooms_trans.Warning_classroom') }}
                                    <input id="id" type="hidden" name="id" class="form-control" value="{{ $classroom->id }}">
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                            {{ trans('classrooms_trans.Close') }}
                                        </button>
                                        <button type="submit" class="btn btn-danger">
                                            {{ trans('classrooms_trans.Delete') }}
                                        </button>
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

    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title" id="exampleModalLabel">
                        {{ trans('classrooms_trans.add_classroom') }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <form action="{{ route('classrooms.store') }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="repeater">
                                <div data-repeater-list="List_Classes">
                                    <div data-repeater-item>
                                        <div class="row">
                                            <div class="col">
                                                <label class="mr-sm-2">
                                                    {{ trans('classrooms_trans.classroom_name_ar') }}
                                                </label>
                                                <input type="text" name="name_classroom" class="form-control">
                                            </div>

                                            <div class="col">
                                                <label class="mr-sm-2">
                                                    {{ trans('classrooms_trans.classroom_name_en') }}
                                                </label>
                                                <input type="text" name="name_classroom_en" class="form-control">
                                            </div>

                                            <div class="col">
                                                <label class="mr-sm-2">
                                                    {{ trans('classrooms_trans.Name_Grade') }}
                                                </label>
                                                <select class="form-control" name="grade_id">
                                                    @foreach ($grades as $grade)
                                                        <option value="{{ $grade->id }}">{{ $grade->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col">
                                                <label class="mr-sm-2">
                                                    {{ trans('classrooms_trans.process') }}
                                                </label>
                                                <input class="btn btn-danger btn-block" data-repeater-delete type="button" value="{{ trans('classrooms_trans.delete_row') }}">
                                            </div>
                                        </div>
                                        <hr>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-12">
                                        <input class="btn btn-primary" data-repeater-create type="button" value="{{ trans('classrooms_trans.add_row') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                {{ trans('classrooms_trans.Close') }}
                            </button>
                            <button type="submit" class="btn btn-success">
                                {{ trans('classrooms_trans.submit') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="delete_all" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title" id="exampleModalLabel">
                        {{ trans('classrooms_trans.delete_classroom') }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('delete_all') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        {{ trans('classrooms_trans.Warning_classroom') }}
                        <input class="text" type="hidden" id="delete_all_id" name="delete_all_id" value="">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            {{ trans('classrooms_trans.Close') }}
                        </button>
                        <button type="submit" class="btn btn-danger">
                            {{ trans('classrooms_trans.submit') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
    </div>

@endsection

@section('js')
    @toastr_js
    @toastr_render

    <script type="text/javascript">
        $(function() {
            $("#btn_delete_all").click(function() {
                var selected = new Array();
                $("#datatable input[type=checkbox]:checked").each(function() {
                    selected.push(this.value);
                });

                if (selected.length > 0) {
                    $('#delete_all').modal('show');
                    $('input[id="delete_all_id"]').val(selected);
                }
            });
        });
    </script>
@endsection
