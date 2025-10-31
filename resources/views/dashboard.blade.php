<x-app-layout>
    <div class="container py-5">
        {{-- Limite la largeur et centre --}}
        <div class="mx-auto" style="max-width: 1000px;">
            <div class="row justify-content-center gx-4 gy-4">

                {{-- Candidats --}}
                <div class="col-12 col-md-6">
                    <div class="card text-white bg-primary shadow text-center h-100">
                        <div class="card-body">
                            <div class="mb-3 d-flex justify-content-center align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-people-fill me-2" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M13 7c0 1.104-.896 2-2 2s-2-.896-2-2 .896-2 2-2 2 .896 2 2zM6 7c0 1.104-.896 2-2 2S2 8.104 2 7s.896-2 2-2 2 .896 2 2z"/>
                                    <path fill-rule="evenodd" d="M2 9c-1 0-1 1-1 1v1h4v-1s0-1-1-1H2zm9 0c-1 0-1 1-1 1v1h4v-1s0-1-1-1h-2z"/>
                                </svg>
                                <h5 class="card-title mb-0">Candidats</h5>
                            </div>
                            <p class="display-4">{{ \App\Models\Candidat::count() }}</p>
                        </div>
                    </div>
                </div>

                {{-- Examinateurs --}}
                <div class="col-12 col-md-6">
                    <div class="card text-white bg-success shadow text-center h-100">
                        <div class="card-body">
                            <div class="mb-3 d-flex justify-content-center align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-person-badge me-2" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M6.5 2a2 2 0 1 1 3 0 2 2 0 0 1-3 0z"/>
                                    <path d="M4.5 6h7v1h-7V6zm0 2h7v1h-7V8zM4 12s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H4z"/>
                                </svg>
                                <h5 class="card-title mb-0">Examinateurs</h5>
                            </div>
                            <p class="display-4">{{ \App\Models\Examinateur::count() }}</p>
                        </div>
                    </div>
                </div>

                {{-- Jurys --}}
                <div class="col-12 col-md-6">
                    <div class="card text-white bg-warning shadow text-center h-100">
                        <div class="card-body">
                            <div class="mb-3 d-flex justify-content-center align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-check-circle me-2" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM6.97 11.03l-3-3 1.414-1.414L6.97 8.202l4.243-4.243 1.414 1.414-5.657 5.657z"/>
                                </svg>
                                <h5 class="card-title mb-0">Jurys</h5>
                            </div>
                            <p class="display-4">{{ \App\Models\Jury::count() }}</p>
                        </div>
                    </div>
                </div>

                {{-- Sessions --}}
                <div class="col-12 col-md-6">
                    <div class="card text-white bg-danger shadow text-center h-100">
                        <div class="card-body">
                            <div class="mb-3 d-flex justify-content-center align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-calendar-event me-2" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M3.5 0a.5.5 0 0 0 0 1h.5v1h8V1h.5a.5.5 0 0 0 0-1h-9zM1 3v12h14V3H1zm1 1h12v10H2V4z"/>
                                    <path d="M11 6h1v1h-1V6zm-2 0h1v1h-1V6zM8 6h1v1H8V6z"/>
                                </svg>
                                <h5 class="card-title mb-0">Sessions</h5>
                            </div>
                            <p class="display-4">{{ \App\Models\Session::count() }}</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
