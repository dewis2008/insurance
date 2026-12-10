@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Naujo savininko pridėjimas') }}</div>
                    <div class="card-body">

                        <form action="{{ route('owners.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label >Vardas</label>
                                <input type="text" class="form-control" name="name">
                            </div>

                            <div class="form-group">
                                <label>Pavarde</label>
                                <input type="text" class="form-control" name="surname">
                            </div>

                            <div class="form-group">
                                <label>Tel. Nr</label>
                                <input type="number" class="form-control" name="phone">
                            </div>
                            <div class="form-group">
                                <label>El. Paštas</label>
                                <input type="email" class="form-control" name="email">
                            </div>
                            <div class="form-group">
                                <label>Adresas</label>
                                <input type="text" class="form-control" name="address">
                            </div>

                            <button type="submit" class="btn btn-success mt-3">Pridėti savininka</button>
                        </form>

                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

