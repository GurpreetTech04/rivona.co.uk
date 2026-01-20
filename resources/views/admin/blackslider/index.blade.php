@extends('layouts.admin')
@section('content')


    <div class="main-content-inner">
        <div class="main-content-wrap">
            <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                <h3>Brands</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                    <li>
                        <a href="{{ route('admin.index') }}">
                            <div class="text-tiny">Dashboard</div>
                        </a>
                    </li>
                    <li>
                        <i class="icon-chevron-right"></i>
                    </li>
                    <li>
                        <div class="text-tiny">Brands</div>
                    </li>
                </ul>
            </div>

            <div class="wg-box">
                <div class="flex items-center justify-between gap10 flex-wrap">
                    <div class="wg-filter flex-grow">
                        <form class="form-search">
                            <fieldset class="name">
                                <input type="text" placeholder="Search here..." class="" name="name"
                                    tabindex="2" value="" aria-required="true" required="">
                            </fieldset>
                            <div class="button-submit">
                                <button class="" type="submit"><i class="icon-search"></i></button>
                            </div>
                        </form>
                    </div>
                    <a class="tf-button style-1 w208" href="{{ route('blackslider') }}"><i
                            class="icon-plus"></i>Add new</a>
                </div>
                <div class="wg-table table-all-user">
                    <div class="table-responsive">


                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Description</th>

                                    <th>Delete</th>
                                    <th>Edit</th>
                                </tr>
                            </thead>

                          <tbody>
                                @foreach ($black as $brand)
                                <tr>
                                    <td>{{ $brand->id }}</td>
                                    <th >

                                            <img src="{{ asset('uploads/black') }}/{{ $brand->image }}" alt="{{ $brand->name }}"  height="150px" width="150px">

                                    </th>
                                    <td>{{ $brand->title }}</td>
                                    <td>{{ $brand->description }}</td>


                                            <th><a href="{{ route('blackdelete',$brand->id) }}" class="btn btn-danger">delete</a></th>




                                            <th><a href="{{ route('blackedit',$brand->id) }}"  class="btn btn-danger">edit</a></th>


                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="divider"></div>
                    <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
