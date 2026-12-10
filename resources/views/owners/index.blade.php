@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">

                    <div class="card-header">{{ __('Automobilių savininkai') }}</div>
                    @auth
                    @if(auth()->user()->isAdmin())
                    <div>
                        <a class="btn btn-primary m-3" href="{{ route('owners.create') }}">Pridėti naują savininką</a>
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
                            <th>Vardas</th>
                            <th>Pavarde</th>
                            <th>Tel. Nr</th>
                            <th>El. Paštas</th>
                            <th>Adresas</th>
                            <th>Automobiliai</th>
                            @auth
                            @if(auth()->user()->isAdmin())
                            <th>Veiksmai</th>
                            @endif
                                @endauth
                            </thead>
                            <tbody>
                            @foreach($owners as $owner)
                                <tr>
                                    <td>{{ $owner->name }}</td>
                                    <td>{{ $owner->surname }}</td>
                                    <td>{{ $owner->phone }}</td>
                                    <td>{{ $owner->email }}</td>
                                    <td>{{ $owner->address }}</td>
                                    <td>
                                        @if($owner->cars->count() == 0)
                                            <span class="text-muted">—</span>
                                        @else
                                            @foreach($owner->cars as $car)
                                                <div>
                                                    @auth
                                                        <a href="{{ route('cars.edit', $car->id) }}">
                                                            {{ $car->brand }} {{ $car->model }}
                                                        </a>
                                                    @else
                                                        <span class="text-muted">{{ $car->brand }} {{ $car->model }}</span>
                                                    @endauth
                                                </div>
                                            @endforeach
                                        @endif
                                    </td>
                                    @auth
                                    @if(auth()->user()->isAdmin())
                                    <td>
                                        <a class="btn btn-dark" href="{{ route('owners.edit', $owner->id) }}">Redaguoti</a>
                                        <form action="{{ route('owners.destroy', $owner->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Panaikinti savininka</button>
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

