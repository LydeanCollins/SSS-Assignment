@extends('layouts.main')

@section('content')

    <main class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 ">
                <section class="card build-card h-100">

                    <form action="{{ route('builds.store') }}" method="post">
                        @csrf

                        <div class="card-header">
                            <span class="badge badge-light">Create Build</span>
                        </div>

                        <div class="card-body">
                            @include('builds._form')
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <button type="submit" class="btn btn-success flex-fill mr-2">
                                Create
                            </button>

                            <a href="{{ route('builds.index') }}" class="btn btn-danger flex-fill ml-2">
                                Cancel
                            </a>
                        </div>

                    </form>
                </section>
            </div>
        </div>
    </main>

@endsection