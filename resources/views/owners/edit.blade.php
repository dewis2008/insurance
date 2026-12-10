@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Savininko redagavimas') }}</div>
                    <div class="card-body">

                        <form action="{{ route('owners.update', $owner->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label >Vardas</label>
                                <input type="text" class="form-control" name="name" value="{{ $owner->name }}">
                            </div>

                            <div class="form-group">
                                <label>Pavarde</label>
                                <input type="text" class="form-control" name="surname" value="{{ $owner->surname }}">
                            </div>

                            <div class="form-group">
                                <label>Tel. Nr</label>
                                <input type="number" class="form-control" name="phone" value="{{ $owner->phone }}">
                            </div>
                            <div class="form-group">
                                <label>El. Paštas</label>
                                <input type="email" class="form-control" name="email" value="{{ $owner->email }}">
                            </div>
                            <div class="form-group">
                                <label>Adresas</label>
                                <input type="text" class="form-control" name="address" value="{{ $owner->address }}">
                            </div>

                            <button type="submit" class="btn btn-success mt-3">Redaguoti savininka</button>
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

