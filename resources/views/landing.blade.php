@extends('layouts.landing')

@section('content')

    {{-- =====================================================
         NAVBAR
         ===================================================== --}}
    @include('partials.navbar')


    {{-- =====================================================
         PENGUMUMAN
         ===================================================== --}}
    <main class="announcement-page">

        <section class="announcement-section">

            <div class="announcement-container">

                <img
                    src="{{ asset('assets/images/pengumuman-sail-hunt.png') }}"
                    alt="Pengumuman Sail & Hunt Chapter I"
                    class="announcement-image"
                >

            </div>

        </section>

    </main>


    {{-- =====================================================
         FOOTER
         ===================================================== --}}
    @include('partials.footer')

@endsection
