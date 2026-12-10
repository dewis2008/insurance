@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">{{ __('Automobiliai') }}</div>

                    @auth
                    @if(auth()->user()->isAdmin())
                    <div>
                        <a class="btn btn-primary m-3" href="{{ route('cars.create') }}">Pridėti naują automobilį</a>
                    </div>
                    @endif
                    @endauth

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif


                        <table class="table table-striped table-hover">
                            <thead>
                            <th>Gamintojas</th>
                            <th>Modelis</th>
                            <th>Pagaminimo metai</th>
                            <th>Spalva</th>
                            <th>Kaina</th>
                            <th>Variklis</th>
                            <th>Kuro tipas</th>
                            <th>Kilometražas</th>
                            <th>Vin numeris</th>
                            <th>Savininkas</th>
                            @auth
                            @if(auth()->user()->isAdmin())
                            <th>Veiksmai</th>
                            @endif
                                @endauth
                            </thead>
                            <tbody>
                            @foreach($cars as $car)
                                <tr>
                                    <td>{{ $car->brand }}</td>
                                    <td>{{ $car->model }}</td>
                                    <td>{{ $car->year }}</td>
                                    <td>{{ $car->color }}</td>
                                    <td>{{ $car->price }}</td>
                                    <td>{{ $car->engine }}</td>
                                    <td>{{ $car->fuel_type }}</td>
                                    <td>{{ $car->mileage }}</td>
                                    <td>{{ $car->vin }}</td>
                                    <td>
                                        @if($car->owner)
                                            @auth
                                                <a href="{{ route('owners.edit', $car->owner->id) }}">
                                                    {{ $car->owner->name }} {{ $car->owner->surname }}
                                                </a>
                                            @else
                                                {{ $car->owner->name }} {{ $car->owner->surname }}
                                            @endauth
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>

                                    @auth
                                    @if(auth()->user()->isAdmin())
                                    <td>
                                        <a class="btn btn-dark" href="{{ route('cars.edit', $car->id) }}">Redaguoti</a>
                                        <form action="{{ route('cars.destroy', $car->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Panaikinti automobili</button>
                                        </form>
                                    </td>
                                    @endif
                                        @endauth
                                </tr>
                            @endforeach
                            </tbody>
                        </table>



                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

