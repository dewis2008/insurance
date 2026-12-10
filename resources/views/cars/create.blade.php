@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Naujo automobilio pridėjimas') }}</div>
                    <div class="card-body">

                        <form action="{{ route('cars.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label >Gamintojas</label>
                                <input type="text" class="form-control" name="brand">
                            </div>

                            <div class="form-group">
                                <label>Modelis</label>
                                <input type="text" class="form-control" name="model">
                            </div>

                            <div class="form-group">
                                <label>Pagaminimo metai</label>
                                <input type="number" class="form-control" name="year">
                            </div>
                            <div class="form-group">
                                <label>Spalva</label>
                                <input type="text" class="form-control" name="color">
                            </div>
                            <div class="form-group">
                                <label>Kaina</label>
                                <input type="number" class="form-control" name="price">
                            </div>
                            <div class="form-group">
                                <label>Variklis</label>
                                <input type="text" class="form-control" name="engine">
                            </div>
                            <div class="form-group">
                                <label>Kuro tipas</label>
                                <input type="text" class="form-control" name="fuel_type">
                            </div>
                            <div class="form-group">
                                <label>Kilometražas</label>
                                <input type="number" class="form-control" name="mileage">
                            </div>
                            <div class="form-group">
                                <label>Vin numeris</label>
                                <input type="text" class="form-control" name="vin">
                            </div>
                            <div class="form-group">
                                <label>Savininkas</label>
                                <select class="form-control" name="owner_id">
                                    <option value="">-- Pasirinkite savininką --</option>
                                    @foreach($owners as $owner)
                                        <option value="{{ $owner->id }}">{{ $owner->name }} {{ $owner->surname }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success mt-3">Pridėti naują automobilį</button>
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

