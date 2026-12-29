@extends('layouts.main')

@section('content')

    <main class="container py-4">
        <div class="row">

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
                                @foreach ($build->components as $component)
                                    <dt>{{ $component->componentCategory->name }} </dt>
                                    <dd>{{ $component->name}}</dd>
                                @endforeach
                            </dl>
                            <div class="d-flex justify-content-between flex-wrap mt-3">
                                <span class="">Status: {{ $build->status }}</span>
                                <span class="">Budget: €{{ $build->budget }}</span>
                            </div>
                        </div>


                        <div class="card-footer d-flex justify-content-between">
                            <a href="{{ route('builds.edit', $build->id) }}" type="button"
                                class="btn btn-success flex-fill mr-2" aria-label="Edit Midnight Gaming PC">
                                Edit
                            </a>

                            <form action="{{ route('builds.delete', $build->id) }}" method="POST" class="flex-fill ml-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger  w-100" aria-label="Delete Midnight Gaming PC">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </article>
                </div>

            @endforeach

            <div class="col-md-6 col-lg-4 mb-4">
                <a href="{{ route('builds.create') }}"
                    class="create-card h-100 d-flex flex-column align-items-center justify-content-center text-center">
                    <span class="display-4" aria-hidden="true">+</span>
                    <span class="h5 mt-2">Create Build</span>
                </a>
            </div>

        </div>
    </main>

@endsection