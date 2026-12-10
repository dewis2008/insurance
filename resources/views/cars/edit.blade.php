@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Automobilio redagavimas') }}</div>
                    <div class="card-body">

                        <form action="{{ route('cars.update', $car->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label >Gamintojas</label>
                                <input type="text" class="form-control" name="brand" value="{{ $car->brand }}">
                            </div>

                            <div class="form-group">
                                <label>Modelis</label>
                                <input type="text" class="form-control" name="model" value="{{ $car->model }}">
                            </div>

                            <div class="form-group">
                                <label>Metai</label>
                                <input type="number" class="form-control" name="year" value="{{ $car->year }}">
                            </div>
                            <div class="form-group">
                                <label>Spalva</label>
                                <input type="text" class="form-control" name="color" value="{{ $car->color }}">
                            </div>
                            <div class="form-group">
                                <label>Kaina</label>
                                <input type="number" class="form-control" name="price" value="{{ $car->price }}">
                            </div>
                            <div class="form-group">
                                <label>Variklis</label>
                                <input type="text" class="form-control" name="engine" value="{{ $car->engine }}">
                            </div>
                            <div class="form-group">
                                <label>Kuro tipas</label>
                                <input type="text" class="form-control" name="fuel_type" value="{{ $car->fuel_type }}">
                            </div>
                            <div class="form-group">
                                <label>Kilometražas</label>
                                <input type="number" class="form-control" name="mileage" value="{{ $car->mileage }}">
                            </div>
                            <div class="form-group">
                                <label>Vin numeris</label>
                                <input type="text" class="form-control" name="vin" value="{{ $car->vin }}">
                            </div>
                            <div class="form-group">
                                <label>Savininkas</label>
                                <select class="form-control" name="owner_id">
                                    <option value="">-- Pasirinkite savininką --</option>
                                    @foreach($owners as $owner)
                                        <option value="{{ $owner->id }}" {{ $car->owner_id == $owner->id ? 'selected' : '' }}>
                                            {{ $owner->name }} {{ $owner->surname }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success mt-3">Redaguoti automobilį</button>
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

