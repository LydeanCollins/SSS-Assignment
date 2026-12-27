@extends('layouts.main')

@section('content')

 <main class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 mb-0">Saved Builds</h2>
            <a href="#" class="btn btn-dark">Create Build</a>
        </div>

        @foreach($builds as $build)
            <div class="col-md-6 col-lg-4 mb-4">
                <article class="card build-card h-100">
                    <div class="card-header">
                        <span class="badge badge-light">{{ $build->category }}</span>

                    </div>
                        <div class="card-body">
                            <h3 class="card-title h5">{{ $build->name }}</h3>

                            <p class="card-text text-muted">
                                {{ $build->description }}
                            </p>

                            <dl class="component-list mb-0">
                                <dt>Processor</dt>
                                <dd>{{ $build->processor }}</dd>

                                <dt>Graphics Card</dt>
                                <dd>{{ $build->graphics_card }}</dd>

                                <dt>Memory</dt>
                                <dd>{{ $build->memory }}</dd>

                                <dt>Storage</dt>
                                <dd>{{ $build->storage }}</dd>
                            </dl>
                        </div>

                    </div>

                    <div class="card-footer d-flex justify-content-between">
                        <button
                            type="button"
                            class="btn btn-outline-dark btn-sm"
                            aria-label="Edit Midnight Gaming PC"
                        >
                            Edit
                        </button>

                        <button
                            type="button"
                            class="btn btn-outline-danger btn-sm"
                            aria-label="Delete Midnight Gaming PC"
                        >
                            Delete
                        </button>
                    </div>
                </article>
            </div>
        @endforeach

        </div>
    </main>

@endsection